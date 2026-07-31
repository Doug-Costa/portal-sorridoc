<?php

/**
 * Laravel Deployment Utility for Shared Hosting
 * This script allows you to run Artisan commands without terminal access.
 * 
 * SECURITY WARNING: 
 * 1. Change the $password below.
 * 2. Delete this file after use or keep it behind a strong password.
 * 3. Place this in your /public directory.
 */

$password = 'mudar_esta_senha_123'; // CHANGE THIS!

if (!isset($_GET['pw']) || $_GET['pw'] !== $password) {
    die('Unauthorized. Usage: deploy.php?pw=YOUR_PASSWORD&cmd=COMMAND');
}

$allowedCommands = [
    'migrate' => 'migrate --force',
    'migrate-status' => 'migrate:status',
    'config-cache' => 'config:cache',
    'route-cache' => 'route:cache',
    'view-cache' => 'view:cache',
    'cache-clear' => 'cache:clear',
    'storage-link' => 'storage:link',
    'optimize' => 'optimize',
    'unzip' => 'special:unzip',
];

$cmd = $_GET['cmd'] ?? 'list';

if ($cmd === 'list') {
    echo "<h1>Laravel Deployment Utility</h1>";
    echo "<p>Upload your <b>portal-sorrimed-deploy.zip</b> to the root folder before unzipping.</p>";
    echo "<ul>";
    foreach ($allowedCommands as $key => $fullCmd) {
        echo "<li><a href='?pw=$password&cmd=$key'>$key</a> ($fullCmd)</li>";
    }
    echo "</ul>";
    exit;
}

if (!array_key_exists($cmd, $allowedCommands)) {
    die("Command not allowed. Allowed: " . implode(', ', array_keys($allowedCommands)));
}

if ($cmd === 'unzip') {
    $zipFile = __DIR__ . '/../portal-sorrimed-deploy.zip';
    if (!file_exists($zipFile)) {
        die("Zip file not found: $zipFile");
    }
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        $zip->extractTo(__DIR__ . '/../');
        $zip->close();
        echo "<h1>Success</h1><p>Files extracted successfully.</p>";
    } else {
        echo "<h1>Error</h1><p>Failed to open zip file.</p>";
    }
    echo "<a href='?pw=$password'>Back</a>";
    exit;
}

try {
    // Set up Laravel environment
    require __DIR__ . '/../vendor/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

    // Capture output
    $status = $kernel->call($allowedCommands[$cmd]);
    $output = \Artisan::output();

    echo "<h1>Output for: $cmd</h1>";
    echo "<pre>$output</pre>";
    echo "<p>Status: $status</p>";
    echo "<a href='?pw=$password'>Back</a>";

} catch (Exception $e) {
    echo "<h1>Error</h1>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<a href='?pw=$password'>Back</a>";
}
