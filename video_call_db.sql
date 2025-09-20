

USE ecommerce;

CREATE TABLE video_calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    offer TEXT NULL,
    answer TEXT NULL,
    ice_candidates TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
