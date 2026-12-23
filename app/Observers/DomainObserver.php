<?php

namespace App\Observers;

use App\Jobs\CheckDomainStatusJob;
use App\Jobs\RegenerateTraefikConfigJob;
use App\Models\Domain;

class DomainObserver
{
    public function created(Domain $domain): void
    {
        $this->regenerateTraefikConfig();

        CheckDomainStatusJob::dispatch($domain);
    }

    public function updated(Domain $domain): void
    {
        if ($domain->wasChanged('name')) {
            $this->regenerateTraefikConfig();
        }
    }

    public function deleted(Domain $domain): void
    {
        $this->regenerateTraefikConfig();
    }

    public function forceDeleted(Domain $domain): void
    {
        $this->regenerateTraefikConfig();
    }

    /**
     * The job rebuilds the file from the database, so it must only run once the
     * change is committed. Otherwise a fast worker writes the previous state.
     */
    private function regenerateTraefikConfig(): void
    {
        RegenerateTraefikConfigJob::dispatch()->afterCommit();
    }
}
