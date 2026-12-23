<?php

namespace Tests\Feature;

use App\Jobs\CheckDomainStatusJob;
use App\Jobs\RegenerateTraefikConfigJob;
use App\Models\Domain;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

class RegenerateTraefikConfigJobTest extends TestCase
{
    use RefreshDatabase;

    private string $file;

    protected function setUp(): void
    {
        parent::setUp();

        $this->file = tempnam(sys_get_temp_dir(), 'traefik');
        config(['services.traefik.dynamic_file' => $this->file]);
    }

    protected function tearDown(): void
    {
        @unlink($this->file);

        parent::tearDown();
    }

    public function test_it_uses_the_default_traefik_names(): void
    {
        Domain::factory()->create(['name' => 'go.example.com']);

        $http = $this->generate();

        $this->assertSame([
            'rule' => 'Host(`go.example.com`)',
            'entrypoints' => ['websecure'],
            'service' => 'laravel-app',
            'tls' => ['certResolver' => 'letsencrypt'],
        ], $http['routers']['custom-go-example-com']);
        $this->assertSame(['laravel-app'], array_keys($http['services']));
    }

    public function test_it_uses_the_configured_traefik_names(): void
    {
        config([
            'services.traefik.entrypoint' => 'https',
            'services.traefik.cert_resolver' => 'myresolver',
            'services.traefik.service' => 'marketix-staging',
            'services.traefik.app_url' => 'http://marketix-app:8000',
        ]);
        Domain::factory()->create(['name' => 'go.example.com']);

        $http = $this->generate();
        $router = $http['routers']['custom-go-example-com'];

        $this->assertSame(['https'], $router['entrypoints']);
        $this->assertSame('marketix-staging', $router['service']);
        $this->assertSame(['certResolver' => 'myresolver'], $router['tls']);
        $this->assertSame([
            'marketix-staging' => [
                'loadBalancer' => ['servers' => [['url' => 'http://marketix-app:8000']]],
            ],
        ], $http['services']);
    }

    public function test_a_new_domain_is_part_of_the_config_written_on_creation(): void
    {
        $this->runTraefikJobOnDispatch();

        Domain::factory()->create(['name' => 'new.example.com']);

        $this->assertSame(['custom-new-example-com'], $this->writtenRouters());
    }

    public function test_renaming_a_domain_writes_the_new_name(): void
    {
        $this->runTraefikJobOnDispatch();
        $domain = Domain::factory()->create(['name' => 'old.example.com']);

        $domain->update(['name' => 'renamed.example.com']);

        $this->assertSame(['custom-renamed-example-com'], $this->writtenRouters());
    }

    public function test_deleting_a_domain_removes_its_route(): void
    {
        $this->runTraefikJobOnDispatch();
        $domain = Domain::factory()->create(['name' => 'gone.example.com']);

        $domain->delete();

        $this->assertSame([], $this->writtenRouters());
    }

    public function test_the_job_waits_for_a_surrounding_transaction_to_commit(): void
    {
        $this->runTraefikJobOnDispatch();

        DB::transaction(function () {
            Domain::factory()->create(['name' => 'tx.example.com']);

            $this->assertSame('', file_get_contents($this->file));
        });

        $this->assertSame(['custom-tx-example-com'], $this->writtenRouters());
    }

    public function test_updating_other_attributes_does_not_regenerate_the_config(): void
    {
        $domain = Domain::factory()->create();
        Queue::fake();

        $domain->update(['last_checked_at' => now()]);

        Queue::assertNotPushed(RegenerateTraefikConfigJob::class);
    }

    /** Undo the base TestCase fake so the job really runs, on the sync queue. */
    private function runTraefikJobOnDispatch(): void
    {
        Queue::fake([CheckDomainStatusJob::class]);
    }

    private function generate(): array
    {
        (new RegenerateTraefikConfigJob)->handle();

        return Yaml::parseFile($this->file)['http'];
    }

    private function writtenRouters(): array
    {
        return array_keys(Yaml::parseFile($this->file)['http']['routers']);
    }
}
