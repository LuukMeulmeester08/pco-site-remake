#!/usr/bin/env php
<?php

$dbPath = __DIR__ . '/database/database.sqlite';
$sqlDir  = __DIR__ . '/database';

// Create database file if it doesn't exist
if (!file_exists($dbPath)) {
    touch($dbPath);
    echo "Created database at $dbPath\n";
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Run SQL files in order (0_reset, 1_blogposts, etc.)
$files = glob($sqlDir . '/*.sql');
sort($files);

foreach ($files as $file) {
    echo "Running " . basename($file) . "...\n";
    $sql = file_get_contents($file);
    $pdo->exec($sql);
}

echo "Migration complete.\n";
