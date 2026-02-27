CREATE DATABASE IF NOT EXISTS landing_page_db;
USE landing_page_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    discount_price DECIMAL(10, 2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS landing_page_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    section_name VARCHAR(100) NOT NULL UNIQUE,
    title TEXT,
    subtitle TEXT,
    content TEXT,
    button_text VARCHAR(100),
    image_path VARCHAR(255),
    is_visible TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    product_id INT,
    quantity INT DEFAULT 1,
    total_price DECIMAL(10, 2),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    description VARCHAR(255)
);

-- Insert default settings
INSERT INTO settings (key_name, value, description) VALUES 
('whatsapp_number', '01700000000', 'WhatsApp number for contact'),
('site_title', 'আঙ্গুর বাগান - প্রিমিয়াম কোয়ালিটি', 'Main landing page title'),
('delivery_charge', '0', 'Default delivery charge');

-- Insert default admin
INSERT INTO admins (email, password) VALUES ('admin@admin.com', '$2y$10$U7vN6V6n.7Y5Z.xI7iB3X.x6kS.k7x/kYg7jJjY.g7jJjY.g7jJjY'); -- password is '12345678' hashed

-- Insert default sections based on the image
INSERT INTO landing_page_sections (section_name, title, subtitle, content) VALUES 
('header_banner', 'বাইকুনুর আঙ্গুর ২ পিচ একেলো আঙ্গুর ২ পিচ', '২ জাতের আঙ্গুর গাছ', NULL),
('promo_box', 'আপনি আছেন কি?', '৪ পিস আঙ্গুর গাছ ডেলিভারি চার্জ সহ সারা বাংলাদেশ চ্যালেঞ্জ অফার প্রাইস এক সপ্তাহ জন্য দেয়া হলো ৮৯৯ টাকা', NULL),
('features', 'আমাদের উপর কেন আস্থা রাখবেন?', NULL, '<ul><li>প্রতিটি চারার উচ্চতা ১.৫ / ২ ফুট</li><li>এটি খেতে খুব মিষ্টি এবং টিপানো মজবুত ফ্লেভার থাকে। - আংটিরিটরিতে মায়া কম, এটি খেতে খুবই আরামদায়ক।</li><li>আমরা প্রতিটি চাষীর ১০০% জাতের নিশ্চয়তা।</li><li>রোপনের পরের বছরই ফলন পাবেন ইনশাআল্লাহ।</li><li>৩০ দিনের মধ্যে কোন চারা মারা গেলে ফ্রী রিপ্লেসমেন্ট।</li></ul>'),
('pricing', 'প্যাকেজে যা রয়েছে', 'বিদেশি আঙ্গুর গাছ ১৪০০ টাকা + ডেলিভারি চার্জ ২০০ টাকা = ১৬০০ টাকা/-', 'বর্তমান অফার মূল্য<br>আঁততুর্ক আঙ্গুর গাছ<br>অফার মূল্য মাত্র ৪১৯ টাকা/- (ডেলিভারি চার্জ ফ্রি)<br>অফারটি লুফে নিতে এখনি "অর্ডার করতে চাই" বাটনে ক্লিক করুন'),
('footer_promo', 'এই মুহূর্তে ডেলিভারি চার্জ সারা বাংলাদেশ ফ্রি ০ টাকা/-', 'অর্ডারটি কনফার্ম করতে , নিচের ফরমটি সম্পূর্ণ পূরণ করুন', NULL);
