<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

function unishareActiveCommit(string $releases): ?string
{
    $pointer = $releases.'/active';
    $commit = is_file($pointer) ? trim((string) @file_get_contents($pointer)) : '';

    return preg_match('/\A[0-9a-f]{40}\z/', $commit) ? $commit : null;
}

function unishareBoot(string $root, string $shared, string $public): Application
{
    require $root.'/vendor/autoload.php';
    $app = require $root.'/bootstrap/app.php';
    $app->useEnvironmentPath($shared);
    $app->useStoragePath($shared.'/storage');
    $app->usePublicPath($public);

    return $app;
}

function unishareRemoveRelease(string $directory): void
{
    if (! is_dir($directory) || is_link($directory)) {
        return;
    }

    $entries = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($entries as $entry) {
        if ($entry->isDir() && ! $entry->isLink()) {
            rmdir($entry->getPathname());
        } else {
            unlink($entry->getPathname());
        }
    }

    rmdir($directory);
}

function unishareActivateRelease(string $shared, string $commit): void
{
    $inbox = dirname($shared).'/unishare-incoming';
    $manifest = is_file($inbox.'/release.json')
        ? json_decode((string) @file_get_contents($inbox.'/release.json'), true)
        : null;

    if (! is_array($manifest) || ($manifest['commit'] ?? null) !== $commit
        || ! is_string($digest = $manifest['sha256'] ?? null) || ! preg_match('/\A[0-9a-f]{64}\z/', $digest)) {
        return;
    }

    $releases = $shared.'/releases';
    if (! is_dir($releases) && ! @mkdir($releases, 0755) && ! is_dir($releases)) {
        throw new RuntimeException('Cannot create the UniShare release directory.');
    }

    $lock = fopen($releases.'/activate.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Cannot open the UniShare release lock.');
    }

    try {
        if (! flock($lock, LOCK_EX | LOCK_NB)) {
            return;
        }

        $active = unishareActiveCommit($releases);
        if ($active === $commit) {
            return;
        }

        $archive = $releases.'/pending.zip';
        $root = $releases.'/'.$commit;
        if (! is_file($root.'/.ready') || trim((string) file_get_contents($root.'/.ready')) !== $digest) {
            unishareRemoveRelease($root);
            try {
                if (! @copy($inbox.'/release.zip', $archive) || hash_file('sha256', $archive) !== $digest) {
                    return;
                }

                (new PharData($archive))->extractTo($root);
                if (! is_file($root.'/vendor/autoload.php') || ! is_file($root.'/bootstrap/app.php')
                    || ! is_dir($root.'/bootstrap/cache') || ! is_dir($root.'/public/assets')) {
                    throw new RuntimeException('The UniShare release is missing required files.');
                }

                if (file_put_contents($root.'/.ready', $digest) === false) {
                    throw new RuntimeException('Cannot mark the UniShare package as ready.');
                }
            } finally {
                if (is_file($archive)) {
                    unlink($archive);
                }
            }
        }

        $app = unishareBoot($root, $shared, $root.'/public');
        $kernel = $app->make(Kernel::class);
        if ($kernel->call('migrate', ['--force' => true]) !== 0) {
            throw new RuntimeException('UniShare migrations failed. '.$kernel->output());
        }

        if (file_put_contents($releases.'/active.next', $commit."\n") === false
            || ! rename($releases.'/active.next', $releases.'/active')) {
            throw new RuntimeException('Cannot make the UniShare release active.');
        }

        try {
            foreach (glob($releases.'/*', GLOB_ONLYDIR) ?: [] as $directory) {
                $id = basename($directory);
                if ($id !== $active && $id !== $commit && preg_match('/\A[0-9a-f]{40}\z/', $id)
                    && filemtime($directory) < time() - 3600) {
                    unishareRemoveRelease($directory);
                }
            }
        } catch (Throwable $exception) {
            error_log('UniShare release cleanup: '.$exception->getMessage());
        }
    } finally {
        fclose($lock);
    }
}
