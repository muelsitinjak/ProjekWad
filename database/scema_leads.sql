-- Skema tabel leads untuk B2B Lead Generation
CREATE TABLE IF NOT EXISTS leads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    company_name VARCHAR(255),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50),
    service_interest VARCHAR(255),
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_service_interest (service_interest)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contoh data dummy
INSERT IGNORE INTO leads (full_name, company_name, email, phone, service_interest) VALUES
('John Doe', 'Tech Corp', 'john.doe@techcorp.com', '+1234567890', 'Web Development'),
('Jane Smith', 'Business Solutions', 'jane.smith@bsolutions.com', '+0987654321', 'Digital Marketing');