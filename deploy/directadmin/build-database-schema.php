<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Migrations\DatabaseMigrationRepository;
use Illuminate\Support\Facades\DB;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$connection = DB::connection('mariadb');
DB::setDefaultConnection('mariadb');
$repository = new DatabaseMigrationRepository($app['db'], 'migrations');

echo "-- UniShare schema for a new, empty MariaDB database.\n";
echo "-- Apply upgrades to an existing database with php artisan migrate.\n\n";

$write = static function (array $queries): void {
    foreach ($queries as $query) {
        if (preg_match('/^(create|alter) table /i', $query['query'])) {
            echo $query['query'].";\n";
        }
    }
};
$write($connection->pretend(fn () => $repository->createRepository()));

foreach (glob($root.'/database/migrations/*.php') as $file) {
    $migration = require $file;
    $write($connection->pretend(fn () => $migration->up()));
    $name = basename($file, '.php');
    echo "insert into `migrations` (`migration`, `batch`) values ('".$name."', 1);\n";
}
