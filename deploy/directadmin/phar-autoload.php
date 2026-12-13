<?php

$root = dirname(__DIR__);
$archive = 'phar://'.str_replace('\\', '/', $root).'/vendor.zip';
$loader = require $archive.'/vendor/autoload.php';

$classMap = [];
foreach ($loader->getClassMap() as $class => $path) {
    $relative = match (true) {
        str_starts_with($class, 'App\\') => 'app/'.substr($class, 4),
        str_starts_with($class, 'Database\\Factories\\') => 'database/factories/'.substr($class, 19),
        str_starts_with($class, 'Database\\Seeders\\') => 'database/seeders/'.substr($class, 17),
        default => null,
    };

    if ($relative !== null) {
        $classMap[$class] = $root.'/'.str_replace('\\', '/', $relative).'.php';
    }
}

$loader->addClassMap($classMap);
$loader->addClassMap([
    Illuminate\Foundation\Bootstrap\LoadConfiguration::class => $root.'/vendor/laravel/framework/src/Illuminate/Foundation/Bootstrap/LoadConfiguration.php',
]);
$loader->setPsr4('App\\', $root.'/app');
$loader->setPsr4('Database\\Factories\\', $root.'/database/factories');
$loader->setPsr4('Database\\Seeders\\', $root.'/database/seeders');

return $loader;
