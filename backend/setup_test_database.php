<?php
/**
 * Test Database Setup Script
 * Creates an SQLite database with the same schema for testing
 */

$dbPath = __DIR__ . '/test_database.sqlite';

// Remove existing test database
if (file_exists($dbPath)) {
    unlink($dbPath);
}

try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Creating test database at: $dbPath\n\n";

    // Admin Users Table
    echo "Creating ts_admin_users table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_admin_users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Insert default admin (password: admin123)
    $db->exec("INSERT INTO ts_admin_users (username, email, password) VALUES
        ('admin', 'admin@aroohaleisure.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')");

    // Banner Videos Table
    echo "Creating ts_banner_videos table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_banner_videos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        video_url VARCHAR(500) NOT NULL,
        filename VARCHAR(255) NOT NULL,
        heading VARCHAR(255),
        description TEXT,
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Articles Table
    echo "Creating ts_articles table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_articles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        author VARCHAR(100),
        content TEXT NOT NULL,
        description TEXT,
        image VARCHAR(500),
        banner_image VARCHAR(500),
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_articles_status ON ts_articles(status)");

    // Packages Table
    echo "Creating ts_packages table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_packages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL UNIQUE,
        heading VARCHAR(255),
        sub_heading VARCHAR(255),
        location VARCHAR(255),
        price DECIMAL(10,2) NOT NULL,
        start_date DATE,
        end_date DATE,
        pickup_option VARCHAR(255),
        reviews INTEGER DEFAULT 0,
        rating DECIMAL(2,1) DEFAULT 5.0,
        days INTEGER NOT NULL,
        nights INTEGER NOT NULL,
        tour_inclusions TEXT,
        tour_exclusions TEXT,
        map_location VARCHAR(500),
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_packages_status ON ts_packages(status)");

    // Package Days Table
    echo "Creating ts_package_days table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_package_days (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        package_id INTEGER NOT NULL,
        day_number INTEGER NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        FOREIGN KEY (package_id) REFERENCES ts_packages(id) ON DELETE CASCADE
    )");

    // Package Highlight Images Table
    echo "Creating ts_package_highlight_images table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_package_highlight_images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        package_id INTEGER NOT NULL,
        image_url VARCHAR(500) NOT NULL,
        filename VARCHAR(255) NOT NULL,
        caption VARCHAR(255),
        FOREIGN KEY (package_id) REFERENCES ts_packages(id) ON DELETE CASCADE
    )");

    // Package Additional Details Table
    echo "Creating ts_package_additional_details table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_package_additional_details (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        package_id INTEGER NOT NULL,
        heading VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        FOREIGN KEY (package_id) REFERENCES ts_packages(id) ON DELETE CASCADE
    )");

    // Package Pricing Table
    echo "Creating ts_package_pricing table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_package_pricing (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        package_id INTEGER NOT NULL,
        adult_price DECIMAL(10,2) NOT NULL,
        single_price DECIMAL(10,2) NOT NULL,
        child_6_11_price DECIMAL(10,2) NOT NULL,
        child_2_5_price DECIMAL(10,2) NOT NULL,
        infant_price DECIMAL(10,2) NOT NULL,
        departure_date DATE NOT NULL,
        FOREIGN KEY (package_id) REFERENCES ts_packages(id) ON DELETE CASCADE
    )");

    // Services Table
    echo "Creating ts_services table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        icon_class VARCHAR(100),
        short_description TEXT,
        description TEXT,
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Testimonials Table
    echo "Creating ts_testimonials table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_testimonials (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(255) NOT NULL,
        designation VARCHAR(255),
        description TEXT NOT NULL,
        image VARCHAR(500),
        rating DECIMAL(2,1) DEFAULT 5.0,
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_testimonials_status ON ts_testimonials(status)");

    // Contacts Table
    echo "Creating ts_contacts table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100),
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        comments TEXT NOT NULL,
        status VARCHAR(20) DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_contacts_status ON ts_contacts(status)");

    // Gallery Table
    echo "Creating ts_gallery table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_gallery (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        location_name VARCHAR(255),
        image_url VARCHAR(500) NOT NULL,
        filename VARCHAR(255) NOT NULL,
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_gallery_status ON ts_gallery(status)");

    // Home Slides Table
    echo "Creating ts_home_slides table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_home_slides (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title VARCHAR(255) NOT NULL,
        location_name VARCHAR(255),
        image_url VARCHAR(500) NOT NULL,
        filename VARCHAR(255) NOT NULL,
        display_order INTEGER DEFAULT 0,
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    $db->exec("CREATE INDEX idx_slides_order ON ts_home_slides(display_order)");

    // Newsletter Subscribers Table
    echo "Creating ts_newsletter_subscribers table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_newsletter_subscribers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email VARCHAR(255) NOT NULL UNIQUE,
        status VARCHAR(20) DEFAULT 'active',
        subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Visas Table (missing from original schema but used in code)
    echo "Creating ts_visas table...\n";
    $db->exec("CREATE TABLE IF NOT EXISTS ts_visas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        country_name VARCHAR(255) NOT NULL,
        visa_type VARCHAR(100),
        category VARCHAR(50),
        price DECIMAL(10,2),
        processing_time VARCHAR(100),
        requirements TEXT,
        image_url VARCHAR(500),
        status VARCHAR(20) DEFAULT 'active',
        display_order INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    echo "\n✅ Database schema created successfully!\n";
    echo "Database location: $dbPath\n";

} catch (PDOException $e) {
    echo "❌ Error creating database: " . $e->getMessage() . "\n";
    exit(1);
}
