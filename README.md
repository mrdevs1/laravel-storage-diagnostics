
# Laravel Storage Diagnostics

A practical Laravel Artisan command for checking filesystem configuration and diagnosing storage problems.

## Features

- List configured Laravel storage disks.
- Inspect disk driver configuration.
- Run optional write, read, and delete tests.
- Detect storage permission and connectivity errors.
- Test a specific disk or all configured disks.
- Clean up temporary test files after each test.

## Requirements

- PHP 8.2 or later
- Laravel 11, 12, or 13
- A configured Laravel filesystem disk

## Installation

Copy the command file into your Laravel project:

`app/Console/Commands/DiagnoseStorage.php`

Laravel automatically discovers commands inside the `app/Console/Commands` directory.

No additional package is required.

## Usage

### List and inspect configured disks

```bash
php artisan storage:diagnose
```

This displays the configured disks and their drivers. It does not write files.

### Test a specific disk

```bash
php artisan storage:diagnose --disk=local --write-test
```

### Test another configured disk

```bash
php artisan storage:diagnose --disk=public --write-test
```

### Test all configured disks

```bash
php artisan storage:diagnose --write-test
```

The write test creates a temporary file, checks whether it can be read, and then attempts to delete it.

## Example Output

```text
Storage Diagnostics

Disk      Driver    Write Test
local     local     Passed
public    local     Passed
s3        s3        Passed

Storage diagnostics completed.
```

Without `--write-test`, the command reports that file operations were not tested.

## Common Problems

### Permission denied

Check the permissions of the storage directory and ensure the PHP process can write to it.

### S3 connection failure

Check the AWS credentials, bucket name, region, and endpoint configuration.

### Public file URL not working

Check the public disk configuration and ensure the storage symbolic link exists.

### Disk not configured

Check `config/filesystems.php` and verify the disk name.

## Safety Notes

- The command does not modify existing application files.
- Write tests use randomly generated temporary filenames.
- Temporary files are deleted after testing.
- Run write tests carefully on production storage.
- Review cloud storage costs and permissions before testing remote disks.

## Testing

Run the test suite:

```bash
php artisan test
```

## Project Structure

```text
app/
└── Console/
    └── Commands/
        └── DiagnoseStorage.php

tests/
└── Feature/
    └── StorageDiagnosticsTest.php
```

## References

- [Laravel File Storage](https://laravel.com/docs/13.x/filesystem)
- [Laravel Artisan Commands](https://laravel.com/docs/13.x/artisan)

## License

MIT
