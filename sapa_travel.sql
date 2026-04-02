CREATE DATABASE IF NOT EXISTS sapa_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sapa_travel;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS hotels;
DROP TABLE IF EXISTS tours;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    short_description VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    address VARCHAR(255) NOT NULL,
    ticket_price DECIMAL(12,2) DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 5.0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    schedule VARCHAR(255) NOT NULL,
    duration_days INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    address VARCHAR(255) NOT NULL,
    price_per_night DECIMAL(12,2) NOT NULL,
    rating DECIMAL(2,1) DEFAULT 5.0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_id INT NOT NULL,
    travel_date DATE NOT NULL,
    guests INT NOT NULL,
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (name, email, password) VALUES
('Admin Demo', 'admin@sapa.com', '$2y$12$VVA6gnR1ECZLkz1nngw1LOfMon71Ha5cN7QmzYlpa2XnPMjmJY2/6');

INSERT INTO locations (name, short_description, description, image, address, ticket_price, rating) VALUES
('Fansipan', 'Nóc nhà Đông Dương với khung cảnh hùng vĩ.', 'Fansipan là địa điểm nổi tiếng nhất Sa Pa, phù hợp cho du khách thích săn mây, chụp ảnh và khám phá thiên nhiên.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=1200&q=80', 'Sa Pa, Lào Cai', 800000, 4.9),
('Bản Cát Cát', 'Ngôi làng du lịch mang đậm bản sắc vùng cao.', 'Bản Cát Cát nổi bật với nhà gỗ, suối, cối xay nước và các hoạt động văn hóa truyền thống của người H’Mông.', 'https://images.unsplash.com/photo-1578469645742-46cae010e5d4?auto=format&fit=crop&w=1200&q=80', 'Xã San Sả Hồ, Sa Pa', 150000, 4.7),
('Núi Hàm Rồng', 'Vườn hoa và điểm ngắm toàn cảnh thị xã Sa Pa.', 'Núi Hàm Rồng là nơi lý tưởng để ngắm toàn cảnh Sa Pa từ trên cao, với nhiều khu vườn hoa đẹp.', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80', 'Trung tâm thị xã Sa Pa', 70000, 4.6);

INSERT INTO tours (name, description, schedule, duration_days, price) VALUES
('Tour Sa Pa 2N1Đ', 'Khám phá Cát Cát, nhà thờ đá, chợ đêm và thưởng thức ẩm thực địa phương.', 'Hà Nội - Sa Pa - Cát Cát - Chợ đêm', 2, 1890000),
('Tour Fansipan 3N2Đ', 'Trải nghiệm cáp treo Fansipan, săn mây và tham quan các điểm check-in nổi tiếng.', 'Hà Nội - Sa Pa - Fansipan - Moana', 3, 3290000),
('Tour nghỉ dưỡng Sa Pa', 'Phù hợp cho gia đình, nghỉ tại khách sạn view núi và tham quan nhẹ nhàng.', 'Sa Pa - Bản Cát Cát - Hàm Rồng', 2, 2490000);

INSERT INTO hotels (name, description, address, price_per_night, rating) VALUES
('Pine Hill Hotel', 'Khách sạn gần trung tâm, view núi đẹp, phòng sạch và hiện đại.', 'Đường Xuân Viên, Sa Pa', 950000, 4.7),
('Cloudy Sa Pa Resort', 'Không gian yên tĩnh, phù hợp nghỉ dưỡng cặp đôi và gia đình.', 'Bản Cát Cát, Sa Pa', 1250000, 4.8),
('Misty Mountain Hotel', 'Khách sạn phong cách ấm cúng, có cafe và sân ngắm mây.', 'Đường Điện Biên Phủ, Sa Pa', 780000, 4.5);

INSERT INTO posts (user_id, title, content) VALUES
(1, 'Kinh nghiệm săn mây ở Sa Pa', 'Bạn nên đi từ sáng sớm, mang áo ấm và chọn những ngày trời quang để có trải nghiệm săn mây đẹp nhất.'),
(1, 'Ăn gì ở Sa Pa?', 'Đừng bỏ qua thắng cố, lẩu cá tầm, thịt nướng xiên và các món đặc sản vùng cao.'),
(1, 'Lịch trình 2 ngày 1 đêm ở Sa Pa', 'Ngày 1 tham quan trung tâm và Bản Cát Cát, ngày 2 đi Fansipan hoặc Hàm Rồng rồi trở về.');
