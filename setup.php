<?php
/**
 * Setup script for NX Organics project with SQLite
 * This script creates the database, tables, and creates an admin user
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Use the project's autoloader
require __DIR__.'/vendor/autoload.php';

// Configure the database capsule
$dbPath = __DIR__ . '/database/database.sqlite';

// Ensure the database file exists and is writable
if (file_exists($dbPath)) {
    unlink($dbPath);
}

// Create new PDO connection
$pdo = new PDO("sqlite:$dbPath");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create essential tables
echo "Creating database tables...\n";

// Users table
$pdo->exec("
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(191) NOT NULL,
    remember_token VARCHAR(100) NULL,
    is_admin BOOLEAN DEFAULT 0,
    phone VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

// Password reset tokens table
$pdo->exec("
CREATE TABLE password_reset_tokens (
    email VARCHAR(191) PRIMARY KEY,
    token VARCHAR(191) NOT NULL,
    created_at TIMESTAMP NULL
);
");

// Sessions table
$pdo->exec("
CREATE TABLE sessions (
    id VARCHAR(191) PRIMARY KEY,
    user_id INTEGER NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NULL,
    last_activity INTEGER NULL
);
");

// Categories table
$pdo->exec("
CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    sort_order INTEGER DEFAULT 0,
    slug VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

// Products table
$pdo->exec("
CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) NULL,
    stock INTEGER DEFAULT 0,
    is_featured BOOLEAN DEFAULT 0,
    short_description TEXT NULL,
    description TEXT NULL,
    ingredients TEXT NULL,
    how_to_use TEXT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

// Pages table
$pdo->exec("
CREATE TABLE pages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NULL,
    is_published BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

// Settings table (key-value)
$pdo->exec("
CREATE TABLE settings (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
");

// Insert default categories
echo "Inserting categories...\n";
$stmt = $pdo->prepare("
    INSERT INTO categories (name, description, is_active, sort_order, slug) 
    VALUES (?, ?, 1, ?, ?)
");
$stmt->execute(['Hair Care', 'Herbal hair care products for healthy, strong hair.', 0, 'hair-care']);
$stmt->execute(['Skin Care', 'Natural skin care for a healthy glow.', 1, 'skin-care']);
$stmt->execute(['Wellness', 'Herbal wellness products for everyday life.', 2, 'wellness']);
echo "Categories inserted.\n";

// Insert default products
echo "Inserting products...\n";
// Get category IDs
$cats = $pdo->query("SELECT id, slug FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$hairId = $cats[0]['id'] ?? null;
$skinId = $cats[1]['id'] ?? null;
$wellId = $cats[2]['id'] ?? null;

// Herbal Hair Oil
if ($hairId) {
    $pdo->prepare("
        INSERT INTO products (category_id, name, slug, price, sale_price, stock, is_featured, short_description, description, ingredients, how_to_use, is_active)
        VALUES (?, 'Herbal Hair Oil', 'herbal-hair-oil', 1499, 1299, 50, 1, 
            'Nourishing herbal oil for stronger, healthier hair.',
            '<p>NX Organics Herbal Hair Oil is made with natural ingredients to nourish your scalp, reduce hair fall, and promote healthy hair growth.</p>',
            '<p>Natural herbal oils and extracts.</p>',
            '<p>Apply to scalp and hair, massage gently, leave for 1-2 hours or overnight, then wash.</p>',
            1)
    ")->execute([$hairId]);
    echo "  - Herbal Hair Oil inserted\n";
}

// Herbal Face Wash
if ($skinId) {
    $pdo->prepare("
        INSERT INTO products (category_id, name, slug, price, sale_price, stock, is_featured, short_description, description, ingredients, how_to_use, is_active)
        VALUES (?, 'Herbal Face Wash', 'herbal-face-wash', 899, 749, 60, 1,
            'Gentle herbal face wash for fresh, clean skin.',
            '<p>A gentle herbal face wash that cleanses impurities while keeping your skin soft and refreshed.</p>',
            '<p>Natural herbal extracts.</p>',
            '<p>Apply on wet face, massage gently, and rinse with water.</p>',
            1)
    ")->execute([$skinId]);
    echo "  - Herbal Face Wash inserted\n";
}

// Organic Herbal Powder
if ($wellId) {
    $pdo->prepare("
        INSERT INTO products (category_id, name, slug, price, sale_price, stock, is_featured, short_description, description, ingredients, how_to_use, is_active)
        VALUES (?, 'Organic Herbal Powder', 'organic-herbal-powder', 1199, NULL, 40, 1,
            'Pure herbal powder for daily wellness.',
            '<p>NX Organics Herbal Powder is made from carefully selected natural ingredients for everyday wellness.</p>',
            '<p>Pure herbal ingredients.</p>',
            '<p>Use as directed on the package or as advised by your consultant.</p>',
            1)
    ")->execute([$wellId]);
    echo "  - Organic Herbal Powder inserted\n";
}

// Herbal Shampoo
if ($hairId) {
    $pdo->prepare("
        INSERT INTO products (category_id, name, slug, price, sale_price, stock, is_featured, short_description, description, ingredients, how_to_use, is_active)
        VALUES (?, 'Herbal Shampoo', 'herbal-shampoo', 999, 849, 45, 0,
            'Mild herbal shampoo for everyday hair care.',
            '<p>A mild herbal shampoo that cleanses hair gently while maintaining natural moisture.</p>',
            '<p>Herbal extracts and natural cleansers.</p>',
            '<p>Apply to wet hair, lather, and rinse thoroughly.</p>',
            1)
    ")->execute([$hairId]);
    echo "  - Herbal Shampoo inserted\n";
}

// Insert default pages
echo "Inserting pages...\n";
$pages = [
    ['title' => 'About Us', 'slug' => 'about-us', 'content' => '<h2>About NX Organics</h2><p>NX Organics is dedicated to providing pure herbal products for natural everyday care. We believe in the power of nature and carefully craft products that are safe, effective, and trustworthy.</p><p>Our mission is to make herbal care accessible to every home in Pakistan with quality products and reliable Cash on Delivery service.</p>', 'is_published' => true],
    ['title' => 'Shipping Policy', 'slug' => 'shipping-policy', 'content' => '<h2>Shipping Policy</h2><p>We deliver across Pakistan. Orders are typically processed within 1-2 business days and delivered within 3-7 business days depending on your location.</p><p>Free shipping may apply on orders above the configured amount. Cash on Delivery is available.</p>', 'is_published' => true],
    ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<h2>Privacy Policy</h2><p>NX Organics respects your privacy. We collect customer information only to process orders, provide support, and improve our services. We do not sell your personal information.</p>', 'is_published' => true],
    ['title' => 'Terms and Conditions', 'slug' => 'terms-and-conditions', 'content' => '<h2>Terms & Conditions</h2><p>By using this website and placing orders, you agree to our terms. Product images are for illustration; actual packaging may vary. Prices and availability are subject to change.</p>', 'is_published' => true],
];

foreach ($pages as $pg) {
    $pdo->prepare("
        INSERT INTO pages (title, slug, content, is_published) 
        VALUES (?, ?, ?, ?)
    ")->execute([$pg['title'], $pg['slug'], $pg['content'], $pg['is_published'] ? 1 : 0]);
}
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
    $pdo->prepare("
        INSERT INTO settings (key, value) VALUES (?, ?)
    ")->execute([$k, $v]);
}
echo "Settings inserted.\n";

// Create admin user
echo "Creating admin user...\n";
$adminEmail = 'admin@nxorganics.com';
$adminPassword = 'admin123';
$adminPasswordHashed = password_hash($adminPassword, PASSWORD_BCRYPT);

$user = new stdClass();
$user->name = 'Admin';
$user->email = $adminEmail;
$user->password = $adminPasswordHashed;
$user->is_admin = 1;
$user->phone = '+92 300 0000000';

// Insert user manually since we don't have the Eloquent model fully set up
$pdo->prepare("
    INSERT INTO users (name, email, password, is_admin, phone, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
")->execute([$user->name, $user->email, $user->password, $user->is_admin, $user->phone]);

echo "Admin user created: {$adminEmail}\n";

// Close connection
$pdo = null;

echo "\n=== Setup Complete ===\n";
echo "Database: SQLite (database/database.sqlite)\n";
echo "Admin login: admin@nxorganics.com / admin123\n";
echo "Password: admin123\n";