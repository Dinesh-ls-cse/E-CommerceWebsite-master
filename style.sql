USE ecommerce;

CREATE TABLE product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    style VARCHAR(50) NOT NULL,
    color VARCHAR(50) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT
);

-- Sample Data Covering All Styles and Colors
INSERT INTO product (product_name, style, color, image_url, price, description) VALUES
-- Casual Style
('Red Casual Shirt', 'casual', 'red', 'img/red.webp', 499.99, 'A trendy red casual shirt.'),
('Blue Casual Shirt', 'casual', 'blue', 'img/blue.avif', 499.99, 'A cool blue casual shirt.'),
('Green Casual Shirt', 'casual', 'green', 'img/green.webp', 499.99, 'A vibrant green casual shirt.'),
('Black Casual Shirt', 'casual', 'black', 'img/black.jpg', 499.99, 'A classic black casual shirt.'),

-- Formal Style
('Red Formal Shirt', 'formal', 'red', 'img/redformal.avif', 899.99, 'A sleek red formal shirt.'),
('Blue Formal Shirt', 'formal', 'blue', 'img/blueformal.webp', 899.99, 'A professional blue formal shirt.'),
('Green Formal Shirt', 'formal', 'green', 'img/greenformal.avif', 899.99, 'A sharp green formal shirt.'),
('Black Formal Shirt', 'formal', 'black', 'img/blackformal.jpg', 899.99, 'A classic black formal shirt.'),

-- Party Style
('Red Party Dress', 'party', 'red', 'img/redparty.jpg', 1499.99, 'A bold red party dress.'),
('Blue Party Dress', 'party', 'blue', 'img/blueparty.webp', 1499.99, 'A charming blue party dress.'),
('Green Party Dress', 'party', 'green', 'img/greenparty.webp', 1499.99, 'A vibrant green party dress.'),
('Black Party Dress', 'party', 'black', 'img/blackparty.webp', 1499.99, 'A stunning black party dress.'),

-- Office Style
('Red Office Blazer', 'office', 'red', 'img/red-office-blazer.jpg', 1999.99, 'A stylish red office blazer.'),
('Blue Office Blazer', 'office', 'blue', 'img/blue-office-blazer.jpg', 1999.99, 'A sharp blue office blazer.'),
('Green Office Blazer', 'office', 'green', 'img/green-office-blazer.jpg', 1999.99, 'A modern green office blazer.'),
('Black Office Blazer', 'office', 'black', 'img/black-office-blazer.jpg', 1999.99, 'A classic black office blazer.');
