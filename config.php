<?php
// 🔹 Database Configuration (InfinityFree)
$servername = "sql100.infinityfree.com";
$username = "if0_40167407";
$password = "yQ4DzPArGAkx";
$dbname = "if0_40167407_mashallahboutique";

// 🔹 Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 🔹 Check Connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// 🔹 Create products table if not exists
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    badge VARCHAR(50),
    image_url TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($sql)) {
    die('❌ Error creating products table: ' . $conn->error);
}

// 🔹 Create orders table if not exists
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50) UNIQUE NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(255),
    customer_address TEXT NOT NULL,
    customer_city VARCHAR(100) NOT NULL,
    customer_message TEXT,
    items TEXT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'new',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($sql)) {
    die('❌ Error creating orders table: ' . $conn->error);
}

echo "✅ Database Connected and Tables Ready!";
?>
