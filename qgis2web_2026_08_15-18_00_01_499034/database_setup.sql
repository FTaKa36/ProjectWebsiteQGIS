CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS persebaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_desa VARCHAR(100) NOT NULL,
    nama_warung VARCHAR(150) NOT NULL,
    kategori_kuliner INT NOT NULL DEFAULT 1,
    latitude DOUBLE NOT NULL,
    longitude DOUBLE NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@localhost', '$2y$10$eNKGV0CjzSW3urj3zTUWt.YMaOK7H80C9Yy1g/epcWJFqF2jFDUoa', 'admin')
ON DUPLICATE KEY UPDATE email = VALUES(email), password = VALUES(password), role = VALUES(role);
