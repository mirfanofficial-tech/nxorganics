<?php
// Minimal SQLite setup for NX Organics - fresh start
require __DIR__.'/vendor/autoload.php';

// Delete existing database to start fresh
$dbPath = 'database/database.sqlite';
if (file_exists($dbPath)) {
    unlink($dbPath);
    echo "Removed existing database.\n";
}

// Get PDO connection
$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== NX Organics SQLite Setup ===\n\n";

// Create essential tables
echo "Creating tables...\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    password VARCHAR(191) NOT NULL,
    is_admin BOOLEAN DEFAULT 0,
    phone VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    is_active INTEGER DEFAULT 1,
    sort_order INTEGER DEFAULT 0
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    is_featured INTEGER DEFAULT 0,
    is_active INTEGER DEFAULT 1
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS pages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NULL,
    is_published INTEGER DEFAULT 0
);");

$pdo->exec("CREATE TABLE IF NOT EXISTS settings (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NULL
);");

echo "Tables created.\n";

// Insert default categories
echo "Inserting categories...\n";
$stmt = $pdo->prepare("INSERT INTO categories (name, slug, is_active, sort_order) VALUES (?, ?, ?, ?)");
$stmt->execute(['Hair Care', 'hair-care', 1, 0]);
$stmt->execute(['Skin Care', 'skin-care', 1, 1]);
$stmt->execute(['Wellness', 'wellness', 1, 2]);
echo "Categories inserted.\n";

// Insert default products
echo "Inserting products...\n";
$categories = $pdo->query("SELECT id, slug FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$catMap = [];
foreach ($categories as $c) {
    $catMap[$c['slug']] = $c['id'];
}

$products = [
    ['hair-care', 'Herbal Hair Oil', 'herbal-hair-oil', 1499, 1],
    ['skin-care', 'Herbal Face Wash', 'herbal-face-wash', 899, 1],
    ['wellness', 'Organic Herbal Powder', 'organic-herbal-powder', 1199, 1],
    ['hair-care', 'Herbal Shampoo', 'herbal-shampoo', 999, 0],
];

foreach ($products as $prod) {
    $catSlug = $prod[0];
    $catId = $catMap[$catSlug] ?? null;
    $name = $prod[1];
    $slug = $prod[2];
    $price = $prod[3];
    $featured = $prod[4];
    
    if ($catId) {
        $pdo->prepare("
            INSERT INTO products (category_id, name, slug, price, is_featured, is_active) 
            VALUES (?, ?, ?, ?, ?, 1)
        ")->execute([$catId, $name, $slug, $price, $featured]);
        echo "  - {$name} inserted\n";
    }
}

// Insert default pages
echo "Inserting pages...\n";
$pageStmt = $pdo->prepare("INSERT INTO pages (title, slug, content, is_published) VALUES (?, ?, ?, ?)");
$pageStmt->execute(['About Us', 'about-us', '<p>About NX Organics</p>', 1]);
$pageStmt->execute(['Shipping Policy', 'shipping-policy', '<p>Shipping policy</p>', 1]);
$pageStmt->execute(['Privacy Policy', 'privacy-policy', '<p>Privacy policy</p>', 1]);
$pageStmt->execute(['Terms and Conditions', 'terms-and-conditions', '<p>Terms & Conditions</p>', 1]);
echo "Pages inserted.\n";

// Insert settings
echo "Inserting settings...\n";
$settings = [
    'site_name' => 'NX Organics',
    'tagline' => 'Pure Herbal Products',
    'topbar_text' => 'Cash on Delivery | Pure Herbal Products | Free Shipping | Secure Payment',
    'hero_title' => 'Natural Care for Everyday Life',
    'hero_subtitle' => 'Discover NX Organics herbal products made with care, purity, and nature-inspired ingredients for you and your family.',
    'phone' => '+92 300 0000000',
    'email' => 'info@nxorganics.com',
    'whatsapp' => '923000000000',
    'address' => 'Pakistan',
    'footer_about' => 'NX Organics brings you pure herbal products for natural everyday care. Quality, purity, and trust in every product.',
    'shipping_cost' => '200',
    'free_shipping_over' => '3000',
    'meta_description' => 'NX Organics offers pure herbal products for natural everyday care. Cash on delivery available across Pakistan.',
];
foreach ($settings as $k => $v) {
    $pdo->prepare("INSERT INTO settings (key, value) VALUES (?, ?) ON CONFLICT(key) DO UPDATE SET value=excluded.value")->execute([$k, $v]);
}
echo "Settings inserted.\n";

// Create admin user
echo "Creating admin user...\n";
$adminEmail = 'admin@nxorganics.com';
$adminPassword = 'admin123';
$hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);

$pdo->prepare("INSERT INTO users (name, email, password, is_admin, phone) VALUES (?, ?, ?, 1, ?)")->
    execute(['Admin', $adminEmail, $hashedPassword, '+92 300 0000000']);

echo "Admin user created: {$adminEmail}\n";

// Verify
echo "\nVerification:\n";
$user = $pdo->query("SELECT id, name, email, is_admin FROM users WHERE email='{$adminEmail}'")->fetch();
echo "Admin user: id={$user['id']}, name={$user['name']}, email={$user['email']}, is_admin={$user['is_admin']}\n";

$count = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin=1")->fetch()[0];
echo "Total admin users: {$count}\n";

echo "\n=== Setup Complete ===\n";
echo "Database: SQLite (database/database.sqlite)\n";
echo "Admin login: admin@nxorganics.com / admin123\n";