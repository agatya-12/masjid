<?php

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

// Serverless Vercel entrypoint for Laravel
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    // Prevent Symfony Request from stripping '/api' prefix when SCRIPT_NAME is '/api/index.php'
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';

    $storageDirs = [
        '/tmp/storage/app/public',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
        '/tmp/views',
        '/tmp/cache',
        '/tmp/sessions',
    ];
    foreach ($storageDirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    // Sanitize APP_KEY in case env provider added quotes or whitespace
    $rawKey = $_ENV['APP_KEY'] ?? $_SERVER['APP_KEY'] ?? getenv('APP_KEY');
    if (is_string($rawKey) && $rawKey !== '') {
        $cleanKey = trim($rawKey, "\"' \t\r\n");
        $_ENV['APP_KEY'] = $cleanKey;
        $_SERVER['APP_KEY'] = $cleanKey;
        putenv("APP_KEY={$cleanKey}");
    }

    // Map Vercel/Neon DATABASE_URL -> individual Laravel DB_* env vars (PostgreSQL)
    $databaseUrl = $_ENV['DATABASE_URL'] ?? $_SERVER['DATABASE_URL'] ?? getenv('DATABASE_URL');
    if (is_string($databaseUrl) && $databaseUrl !== '') {
        $parts = parse_url($databaseUrl);

        $setEnv = function (string $key, string $val) {
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
            putenv("{$key}={$val}");
        };

        $setEnv('DB_CONNECTION', 'pgsql');
        $setEnv('DB_HOST', $parts['host'] ?? '127.0.0.1');
        $setEnv('DB_PORT', (string) ($parts['port'] ?? 5432));
        $setEnv('DB_DATABASE', ltrim($parts['path'] ?? '/neondb', '/'));
        $setEnv('DB_USERNAME', $parts['user'] ?? '');
        $setEnv('DB_PASSWORD', $parts['pass'] ?? '');
        $setEnv('DB_SSLMODE', 'require');

        // Neon requires endpoint ID for libpq without SNI — pass via server_options
        $pgHost = $parts['host'] ?? '';
        if (str_contains($pgHost, '.neon.tech')) {
            $firstLabel = explode('.', $pgHost)[0];
            $endpointId = preg_replace('/-pooler$/', '', $firstLabel);
            $setEnv('NEON_ENDPOINT_ID', $endpointId);
            // Also set PGOPTIONS as a belt-and-suspenders fallback
            $setEnv('PGOPTIONS', "endpoint={$endpointId}");
        }
    } else {
        // Fallback SQLite ephemeral DB in /tmp when no external DB is configured
        $dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? 'sqlite';
        if ($dbConn === 'sqlite') {
            $tmpDb = '/tmp/database.sqlite';
            if (!file_exists($tmpDb)) {
                $seedDb = __DIR__ . '/seed.sqlite';
                if (!file_exists($seedDb)) {
                    $seedDb = __DIR__ . '/../database/database.sqlite';
                }
                if (file_exists($seedDb)) {
                    @copy($seedDb, $tmpDb);
                } else {
                    @touch($tmpDb);
                }
            }
            $_ENV['DB_DATABASE'] = $tmpDb;
            $_SERVER['DB_DATABASE'] = $tmpDb;
            putenv("DB_DATABASE={$tmpDb}");
        }
    }
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $app->useStoragePath('/tmp/storage');

    // Jalankan migrasi otomatis pada cold start jika VERCEL_AUTO_MIGRATE=true ATAU tabel inti/Passkey belum ada.
    // Setelah tabel tersedia, cold start berikutnya tidak mengulang migrasi sehingga performa tetap cepat.
    $dbConn = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? '';
    $autoMigrate = filter_var(
        $_ENV['VERCEL_AUTO_MIGRATE'] ?? $_SERVER['VERCEL_AUTO_MIGRATE'] ?? getenv('VERCEL_AUTO_MIGRATE'),
        FILTER_VALIDATE_BOOLEAN
    );
    $migratedFlag = '/tmp/.migrated_v4';
    if ($dbConn === 'pgsql' && !file_exists($migratedFlag)) {
        try {
            $app->make(ConsoleKernel::class)->bootstrap();
            $schema = Schema::connection('pgsql');
            $needsBootstrapTables = !$schema->hasTable('users')
                || !$schema->hasTable('webauthn_challenges')
                || !$schema->hasTable('passkey_credentials');

            $migrationSucceeded = true;
            if ($autoMigrate || $needsBootstrapTables) {
                $db = \Illuminate\Support\Facades\DB::connection('pgsql');
                $db->statement('SELECT pg_advisory_lock(987654321)');
                try {
                    $needsSeedLocked = !$schema->hasTable('users');
                    $migrateExit = Artisan::call('migrate', ['--database' => 'pgsql', '--force' => true]);
                    if ($migrateExit !== 0) {
                        $migrationSucceeded = false;
                        error_log('AUTO_MIGRATE_ERR: Artisan migrate exited with code ' . $migrateExit);
                    } elseif ($needsSeedLocked) {
                        $seedExit = Artisan::call('db:seed', ['--database' => 'pgsql', '--force' => true]);
                        if ($seedExit !== 0) {
                            $migrationSucceeded = false;
                            error_log('AUTO_MIGRATE_ERR: Artisan db:seed exited with code ' . $seedExit);
                        }
                    }
                } finally {
                    try {
                        $db->statement('SELECT pg_advisory_unlock(987654321)');
                    } catch (\Throwable) {
                        // Session PostgreSQL otomatis melepas advisory lock jika koneksi terputus
                    }
                }
            }

            if ($migrationSucceeded) {
                @touch($migratedFlag);
            }
        } catch (\Throwable $e) {
            error_log('AUTO_MIGRATE_ERR: ' . $e->getMessage());
        }
    }
}

$app->handleRequest(Request::capture());
