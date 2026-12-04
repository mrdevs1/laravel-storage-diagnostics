
<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorageDiagnosticsTest extends TestCase
{
    public function test_it_lists_configured_storage_disks(): void
    {
        config([
            'filesystems.disks' => [
                'local' => [
                    'driver' => 'local',
                    'root' => storage_path('app/private'),
                ],
            ],
        ]);

        $this->artisan('storage:diagnose')
            ->expectsOutput('Storage Diagnostics')
            ->assertSuccessful();
    }

    public function test_it_runs_a_write_read_and_delete_test(): void
    {
        config([
            'filesystems.disks' => [
                'local' => [
                    'driver' => 'local',
                    'root' => storage_path('app/private'),
                ],
            ],
        ]);

        Storage::fake('local');

        $this->artisan('storage:diagnose', [
            '--disk' => 'local',
            '--write-test' => true,
        ])->assertSuccessful();

        Storage::disk('local')
            ->assertDirectoryEmpty('storage-diagnostics');
    }

    public function test_it_rejects_an_unknown_disk(): void
    {
        config([
            'filesystems.disks' => [
                'local' => [
                    'driver' => 'local',
                    'root' => storage_path('app/private'),
                ],
            ],
        ]);

        $this->artisan('storage:diagnose', [
            '--disk' => 'unknown',
        ])
            ->expectsOutput('Storage disk [unknown] is not configured.')
            ->assertFailed();
    }
}
