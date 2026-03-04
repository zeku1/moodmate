<?php

/**
 * MoodMate — Database Migration & Seeder Script
 * Run: php migrate.php
 * 
 * This will create the database, tables, and seed sample data.
 */

echo "===========================================\n";
echo "  MoodMate — Database Migration\n";
echo "===========================================\n\n";

// Load .env
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '3306';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$dbName = $_ENV['DB_NAME'] ?? 'moodmate';

// Step 1: Connect WITHOUT database (to create it)
try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "[✓] Connected to MySQL server.\n";
} catch (PDOException $e) {
    die("[✗] Connection failed: " . $e->getMessage() . "\n");
}

// Step 2: Run migration.sql
echo "[~] Running migration.sql...\n";
$migrationFile = __DIR__ . '/database/migration.sql';
if (!file_exists($migrationFile)) {
    die("[✗] Migration file not found: {$migrationFile}\n");
}

$sql = file_get_contents($migrationFile);
try {
    $pdo->exec($sql);
    echo "[✓] Database '{$dbName}' and tables created successfully.\n";
} catch (PDOException $e) {
    die("[✗] Migration failed: " . $e->getMessage() . "\n");
}

// Step 3: Run seeder.sql
echo "[~] Running seeder.sql...\n";
$seederFile = __DIR__ . '/database/seeder.sql';
if (!file_exists($seederFile)) {
    die("[✗] Seeder file not found: {$seederFile}\n");
}

$sql = file_get_contents($seederFile);
try {
    $pdo->exec($sql);
    echo "[✓] Seed data inserted successfully.\n";
} catch (PDOException $e) {
    // Ignore duplicate entry errors (seeder already ran)
    if (str_contains($e->getMessage(), 'Duplicate entry')) {
        echo "[!] Seed data already exists (skipped duplicates).\n";
    } else {
        die("[✗] Seeder failed: " . $e->getMessage() . "\n");
    }
}

echo "\n===========================================\n";
echo "  Migration complete! ✅\n";
echo "===========================================\n";
echo "\n";
echo "  Login credentials:\n";
echo "  ┌──────────┬──────────────┬──────────┐\n";
echo "  │ Role     │ Username     │ Password │\n";
echo "  ├──────────┼──────────────┼──────────┤\n";
echo "  │ Admin    │ admin        │ password │\n";
echo "  │ User     │ john_doe     │ password │\n";
echo "  │ User     │ jane_smith   │ password │\n";
echo "  └──────────┴──────────────┴──────────┘\n";
echo "\n  Start server: php -S localhost:8000\n";
echo "  Open: http://localhost:8000\n\n";
