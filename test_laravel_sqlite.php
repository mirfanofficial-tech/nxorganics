<?php
// Minimal Laravel bootstrap with SQLite
require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Configure database capsule
$db = new Illuminate\Database\Capsule\Manager;
$db->addConnection([
    'driver' => 'sqlite',
    'database' => 'database/database.sqlite',
    'prefix' => '',
]);
$db->setAsGlobal(true);
$db->bootEloquent();

// Get the database connection
$connection = $db->connection();
echo "Database connection OK\n";

// Try a simple query
$result = $connection->table("sqlite_master")->where("type", "=")->table("sqlite_master")->get();
echo "Query works\n";

// List tables using raw query
$pdo = $connection->getPdo();
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'");
echo "Tables: ";
foreach ($tables as $row) {
    echo $row['name'] . " ";
}
echo "\n";

// Check if users table exists
$hasUsers = $pdo->query("SELECT COUNT(*) as cnt FROM sqlite_master WHERE type='table' AND name='users'");
$row = $hasUsers->fetch();
echo "Users table exists: " . ($row['cnt'] > 0 ? 'yes' : 'no') . "\n";

// Insert a test user
$pdo->exec("INSERT INTO users (name, email, password, is_admin) VALUES ('Admin', 'admin@nxorganics.com', '$2y$10$92IXUNpkjO0rOQ5cykSL.ekmD2wKnFtosr9QC9/GB.FX5SA.mDZS6', 1)");
echo "Admin user inserted\n";

// Read back the user
$users = $pdo->query("SELECT id, name, email, is_admin FROM users");
echo "Users: ";
foreach ($users as $user) {
    echo "id={$user['id']}, name={$user['name']}, email={$user['email']}, is_admin={$user['is_admin']} ";
}
echo "\n";