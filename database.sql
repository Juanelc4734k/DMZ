-- ============================================================
-- Quantum Core Technologies - Vulnerable Database Setup
-- Para laboratorio de pentesting en DMZ
-- ============================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS quantum_core;
USE quantum_core;

-- Tabla de usuarios (vulnerable: passwords en texto plano)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de mensajes/contactos
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    company VARCHAR(100),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de suscripciones al newsletter
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de logs (para demostrar información sensible)
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabla de archivos subidos
CREATE TABLE IF NOT EXISTS uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    filename VARCHAR(255) NOT NULL,
    filepath VARCHAR(500) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insertar usuarios de prueba (passwords en texto plano - VULNERABLE)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@quantumcore.tech', 'admin123', 'admin'),
('john', 'john@example.com', 'password', 'user'),
('alice', 'alice@example.com', 'alice2024', 'user'),
('bob', 'bob@example.com', '123456', 'user'),
('test', 'test@test.com', 'test', 'user');

-- Insertar datos de ejemplo en contactos
INSERT INTO contacts (name, email, company, message) VALUES
('Sarah Johnson', 'sarah@techcorp.com', 'TechCorp Inc', 'Interested in enterprise solutions'),
('Michael Chen', 'mchen@startup.io', 'Startup.io', 'Need quantum computing integration'),
('Emma Wilson', 'emma@fintech.com', 'FinTech Solutions', 'Looking for secure payment processing');

-- Insertar suscripciones de ejemplo
INSERT INTO newsletter (email) VALUES
('subscriber1@example.com'),
('subscriber2@example.com'),
('subscriber3@example.com');

-- Insertar logs de ejemplo (información sensible)
INSERT INTO logs (user_id, action, ip_address, user_agent) VALUES
(1, 'LOGIN_SUCCESS', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'),
(2, 'LOGIN_FAILED', '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)'),
(1, 'ADMIN_ACCESS', '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');

-- Crear usuario de base de datos (vulnerable: permisos excesivos)
CREATE USER IF NOT EXISTS 'quantum_user'@'localhost' IDENTIFIED BY 'Qu4ntum2024!';
GRANT ALL PRIVILEGES ON quantum_core.* TO 'quantum_user'@'localhost';
FLUSH PRIVILEGES;

-- Vista con información sensible
CREATE VIEW user_credentials AS
SELECT id, username, email, password, role FROM users;

-- Procedimiento almacenado vulnerable
DELIMITER //
CREATE PROCEDURE get_user_by_name(IN user_name VARCHAR(50))
BEGIN
    SET @query = CONCAT('SELECT * FROM users WHERE username = "', user_name, '"');
    PREPARE stmt FROM @query;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //
DELIMITER ;

-- ============================================================
-- VULNERABILIDADES INCLUIDAS:
-- ============================================================
-- 1. Passwords almacenadas en texto plano
-- 2. Usuario de BD con permisos excesivos (ALL PRIVILEGES)
-- 3. Credenciales débiles (admin/admin123, test/test, etc.)
-- 4. Vista que expone credenciales
-- 5. Procedimiento almacenado vulnerable a SQL injection
-- 6. Sin encriptación de datos sensibles
-- 7. Logs con información sensible sin protección
-- ============================================================

-- Mostrar información de configuración
SELECT 'Database setup complete!' AS status;
SELECT COUNT(*) AS total_users FROM users;
SELECT username, role FROM users;
