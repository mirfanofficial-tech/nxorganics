<?php
// Simple test - verify SQLite works with PHP
$dbPath = 'sqlite:' . dirname(__FILE__) . '/database/database.sqlite';
$db = new PDO($dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create a simple table
$db->exec("CREATE TABLE test (id INTEGER, name TEXT)");

// Insert a row
$stmt = $db->prepare("INSERT INTO test (id, name) VALUES (?, ?)");
$stmt->execute([1, "test"]);

// Read back
$rows = $db->query("SELECT * FROM test")->fetchAll();
print_r($rows);

// Clean up
$db->exec("DROP TABLE test");
$db = null;

echo "SQLite works!\n";
?>