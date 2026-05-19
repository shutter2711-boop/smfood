-- คัดลอกโค้ดชุดนี้ไปสร้างเป็นไฟล์ database.sql บน GitHub ได้เลยครับพี่
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'viewer', 'boss') NOT NULL,
    fullname VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(50) NOT NULL UNIQUE,
    product_name VARCHAR(255) NOT NULL,
    cost_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL,
    product_unit VARCHAR(50) NOT NULL DEFAULT 'ชิ้น'
);

CREATE TABLE machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    machine_code VARCHAR(50) NOT NULL UNIQUE,
    machine_name VARCHAR(255) NOT NULL,
    status ENUM('READY', 'MAINTENANCE', 'REPAIR') NOT NULL DEFAULT 'READY',
    last_maintenance DATE NULL,
    next_maintenance DATE NULL
);
