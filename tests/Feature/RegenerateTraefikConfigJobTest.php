<?php

namespace Tests\Feature;

use App\Jobs\RegenerateTraefikConfigJob;
use App\Models\Domain;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    private function generate(): array
    {
        (new RegenerateTraefikConfigJob)->handle();

        return Yaml::parseFile($this->file)['http'];
    }
}
