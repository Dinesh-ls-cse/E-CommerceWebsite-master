

USE ecommerce;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

INSERT INTO products (item_name, price, image_url, description) VALUES

-- Laptops
('Lenovo', 59820, 'img/l1.jpeg', 'Description: 
    Processor: 10th Gen Intel Core i5, 
    Memory: 8GB/16GB DDR4 RAM, 
    Storage: 512GB/1TB SSD, 
    Display: 14-inch Full HD (1920x1080) IPS Display.'),

('Acer', 45520, 'img/l2.jpeg', 'Description: 
    Processor: 10th Gen Intel Core i5, 
    Memory: 8GB/16GB DDR4 RAM, 
    Storage: 512GB/1TB SSD, 
    Display: 15.6-inch Full HD (1920x1080) IPS Display.'),

('HP', 32999, 'img/l3.jpeg', 'Description: 
    Processor: 11th Gen Intel Core i5, 
    Memory: 8GB/16GB DDR4 RAM, 
    Storage: 512GB/1TB SSD, 
    Display: 14-inch/15.6-inch Full HD (1920x1080) IPS Display.'),

-- Headphones
('Defy GravityZ', 1199, 'img/hh1.jpeg', 'Description: 
    Playback Time: Up to 5 hours, 
    Charging Case: Up to 20 hours battery life, 
    Drivers: 6mm Dynamic Drivers, 
    Water Resistance: IPX4 Sweat and Water Resistance.'),

('Boat Neckband', 999, 'img/hh2.jpeg', 'Description: 
    Playback Time: Up to 10 hours, 
    Drivers: 10mm Dynamic Drivers, 
    Water Resistance: IPX5 Sweat and Water Resistance, 
    Quick Charge: 10 minutes charge for 10 hours playback.'),

('Zebronics Boom', 820, 'img/hh3.jpeg', 'Description: 
    Playback Time: Up to 15 hours, 
    Drivers: 40mm Dynamic Drivers, 
    Noise Cancellation: Active Noise Cancellation, 
    Foldable Design: Foldable and Portable Design.'),

('Boult Audio', 599, 'img/hh4.jpeg', 'Description: 
    Playback Time: Up to 15 hours, 
    Drivers: 40mm Dynamic Drivers, 
    Water Resistance: IPX4 Sweat and Water Resistance, 
    Mic: Dual Mic with Noise Cancellation.'),

-- Watches
('Mens Edition', 1120, 'img/ww1.jpeg', 'Description: 
    Movement: Quartz Movement, 
    Water Resistance: Up to 50m Water Resistance, 
    Case Material: Stainless Steel Case, 
    Strap Material: Leather Strap.'),

('Mens Stylish', 2520, 'img/ww2.jpeg', 'Description: 
    Display: Analog Display, 
    Case Size: 42mm, 
    Strap Color: Brown Leather, 
    Additional Features: Date and Day Display.'),

('Ladys Tail', 888, 'img/ww3.jpeg', 'Description: 
    Display: Analog Display, 
    Case Size: 28mm, 
    Strap Material: Stainless Steel Band, 
    Additional Features: Date Display and Water Resistance.'),

('Fairy Casual for Womens', 2820, 'img/ww4.jpeg', 'Description: 
    Movement: Quartz Movement, 
    Case Material: Rose Gold Plated Stainless Steel, 
    Strap Color: Pink Leather Strap, 
    Additional Features: Chronograph and Gemstone Accents.'),

-- Women's Wear
('Aurora', 9820, 'img/w1.jpg', 'Description: 
    Design: A-line silhouette with puff sleeves and a floral print, 
    Fabric: Georgette, lightweight feel, 
    Length: Midi/calf-length, 
    Color: Elegant grey tone.'),

('Lumina', 5520, 'img/w2.jpg', 'Description: 
    Design: Two-piece set with slit skirt and lapel top, 
    Fabric: Georgette satin with floral print, 
    Color: Golden hue, 
    Sizes: XS to XXL.'),

('Adora', 2999, 'img/w3.jpg', 'Description: 
    Design: V-neck, full sleeves with side slit, 
    Fabric: 100% cotton with knit lining, 
    Pattern: Solid color, 
    Care Instructions: Gentle machine wash recommended.'),

-- Men's Wear
('Modern Jeans', 2820, 'img/m1.jpg', 'Description: 
    Design: Slim-fit with distressed finishes, 
    Fabric: High-quality denim with stretch, 
    Color: Indigo, black, pastel shades, 
    Occasion: Casual and semi-formal events.'),

('Denim Jeans', 1820, 'img/pant.jpg', 'Description: 
    Design: Tapered fit, 
    Fabric: Sustainable denim, 
    Color: Classic blue with light fade, 
    Rise: Mid-rise for comfort.'),

('Leather Jacket', 820, 'img/lj.jpg', 'Description: 
    Design: Biker, bomber, or blazer styles, 
    Material: Genuine or faux leather, 
    Color: Black, brown, deep burgundy, 
    Features: Zipper closures, multiple pockets, adjustable cuffs, 
    Occasion: Edgy touch to casual and evening outfits.'),

('Modern Coat', 11820, 'img/coat.jpg', 'Description: 
    Design: Tailored, trench, or oversized coats, 
    Fabric: Wool blends, cashmere, technical fabrics, 
    Color: Neutral tones like beige, gray, navy, 
    Features: Double-breasted fronts, belted waists, structured shoulders, 
    Occasion: Formal events, business wear, everyday attire.'),

-- Kids Wear
('Princess Bloom', 820, 'img/k1.jpg', 'Description: 
    Design: Floral pattern, A-line silhouette, 
    Fabric: Soft, breathable cotton, 
    Color: Pink and green hues, 
    Occasion: Spring outings, garden parties, casual wear, 
    Sizes: Various sizes for different age groups.'),

('Sunshine Smile', 520, 'img/k2.jpg', 'Description: 
    Design: Yellow dress with sun motif and ruffle details, 
    Fabric: Lightweight polyester, 
    Color: Radiant yellow, 
    Occasion: Summer picnics, beach outings, daytime events, 
    Sizes: Toddler to pre-teen sizes.'),

('Mermaids Tail', 888, 'img/k3.jpg', 'Description: 
    Design: Contemporary coat styles with modern silhouettes, 
    Fabric: Wool blends, cashmere, technical fabrics, 
    Color: Neutral tones for versatile pairing, 
    Features: Double-breasted fronts, belted waists, structured shoulders, 
    Occasion: Formal events, business wear, elevating everyday attire.'),

('Fairy Tale Sparkle', 2820, 'img/k4.jpg', 'Description: 
    Movement: Quartz Movement, 
    Case Material: Rose Gold Plated Stainless Steel, 
    Strap Color: Pink Leather Strap, 
    Additional Features: Chronograph and Gemstone Accents.');

    


                                                    