-- Créer la base (si besoin)
-- CREATE DATABASE oneseat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
-- USE oneseat_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    birth_date DATE NULL,
    avatar_path VARCHAR(255) NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
)   ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE videos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT NULL,
    duration_minutes INT UNSIGNED NULL,
    thumbnail_path VARCHAR(255) NULL,
    video_path VARCHAR(255) NULL,
    is_premium TINYINT(1) NOT NULL DEFAULT 1,
    price_cents INT UNSIGNED NOT NULL DEFAULT 499,
    location VARCHAR(200) NULL,
    capture_date DATE NULL,
    cast TEXT NULL,
    director VARCHAR(200) NULL,
    published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
)   ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE purchases (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    video_id INT UNSIGNED NOT NULL,
    amount_cents INT UNSIGNED NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'EUR',
    payment_status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
    stripe_session_id VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_purchases_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_purchases_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
)   ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Index utiles
CREATE INDEX idx_videos_published ON videos(published);
CREATE INDEX idx_purchases_user ON purchases(user_id);
CREATE INDEX idx_purchases_video ON purchases(video_id);