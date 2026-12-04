
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DiagnoseStorage extends Command
{
    protected $signature = 'storage:diagnose
                            {--disk= : Test a specific storage disk}
                            {--write-test : Run write, read, and delete tests}';

    protected $description = 'Diagnose configured Laravel filesystem disks';

    public function handle(): int
    {
        $disks = config('filesystems.disks', []);
        $selectedDisk = $this->option('disk');

        if ($selectedDisk) {
            if (! array_key_exists($selectedDisk, $disks)) {
                $this->error("Storage disk [{$selectedDisk}] is not configured.");

                return self::FAILURE;
            }

            $disks = [
                $selectedDisk => $disks[$selectedDisk],
            ];
        }

        if (empty($disks)) {
            $this->error('No storage disks are configured.');

            return self::FAILURE;
        }

        $this->info('Storage Diagnostics');

        $results = [];
        $hasFailures = false;

        foreach ($disks as $name => $configuration) {
            $driver = $configuration['driver'] ?? 'unknown';
            $writeStatus = 'Not tested';

            if ($this->option('write-test')) {
                try {
                    $this->testDisk($name);

                    $writeStatus = 'Passed';
                } catch (Throwable $exception) {
                    $writeStatus = 'Failed';
                    $hasFailures = true;

                    $this->newLine();
                    $this->error("Disk [{$name}] failed: {$exception->getMessage()}");
                }
            }

            $results[] = [
                $name,
                $driver,
                $writeStatus,
            ];
        }

        $this->newLine();

        $this->table(
            ['Disk', 'Driver', 'Write Test'],
            $results
        );

        if ($hasFailures) {
            $this->error('Storage diagnostics completed with failures.');

            return self::FAILURE;
        }

        $this->info('Storage diagnostics completed.');

        return self::SUCCESS;
    }

    private function testDisk(string $disk): void
    {
        $storage = Storage::disk($disk);

        $path = 'storage-diagnostics/' . Str::uuid() . '.tmp';
        $contents = 'Laravel storage diagnostics test';

        try {
            $stored = $storage->put($path, $contents);

            if (! $stored || ! $storage->exists($path)) {
                throw new \RuntimeException(
                    'Unable to write or locate the temporary test file.'
                );
            }

            $retrieved = $storage->get($path);

            if ($retrieved !== $contents) {
                throw new \RuntimeException(
                    'The stored file content does not match.'
                );
            }

            if (! $storage->delete($path)) {
                throw new \RuntimeException(
                    'Unable to delete the temporary test file.'
                );
            }
        } finally {
            if ($storage->exists($path)) {
                $storage->delete($path);
            }
        }
    }
}
