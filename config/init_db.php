<?php
// Database initialization script
require_once 'database.php';

$conn = db_connect();

// Create products table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(100),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create orders table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50),
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    transaction_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create order_items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
mysqli_query($conn, $sql);

// Create contact_messages table
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Create admin users table
$sql = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

// Insert default admin (username: admin, password: admin123)
$default_password = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT IGNORE INTO admin_users (username, password) VALUES ('admin', '$default_password')";
mysqli_query($conn, $sql);

// Insert sample products
$sample_products = [
    ['Eco Cup 250ml', 'Biodegradable paper cup, perfect for hot and cold beverages', 2.50, 'cup-250ml.jpg', 'Cups', 100],
    ['Eco Cup 500ml', 'Large eco-friendly cup for generous servings', 3.50, 'cup-500ml.jpg', 'Cups', 150],
    ['Food Box Small', 'Compact packaging for snacks and small meals', 4.00, 'box-small.jpg', 'Boxes', 200],
    ['Food Box Medium', 'Versatile medium-sized food container', 5.50, 'box-medium.jpg', 'Boxes', 180],
    ['Food Box Large', 'Spacious container for family-sized meals', 7.00, 'box-large.jpg', 'Boxes', 120],
    ['Container Round 500ml', 'Round leak-proof container', 6.00, 'container-round.jpg', 'Containers', 160],
    ['Container Square 1L', 'Square stackable container', 8.00, 'container-square.jpg', 'Containers', 140],
    ['Takeaway Bag', 'Strong eco-friendly takeaway bag', 1.50, 'bag.jpg', 'Bags', 300]
];

foreach ($sample_products as $product) {
    $check = "SELECT id FROM products WHERE name = '" . mysqli_real_escape_string($conn, $product[0]) . "'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) == 0) {
        $sql = "INSERT INTO products (name, description, price, image, category, stock)
                VALUES ('" . mysqli_real_escape_string($conn, $product[0]) . "',
                        '" . mysqli_real_escape_string($conn, $product[1]) . "',
                        " . $product[2] . ",
                        '" . mysqli_real_escape_string($conn, $product[3]) . "',
                        '" . mysqli_real_escape_string($conn, $product[4]) . "',
                        " . $product[5] . ")";
        mysqli_query($conn, $sql);
    }
}

db_close($conn);

echo "Database initialized successfully!";
?>
