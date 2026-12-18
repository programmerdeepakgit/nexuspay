CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value MEDIUMTEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS payment_links (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 token_hash CHAR(64) NOT NULL UNIQUE,
 amount DECIMAL(10,2) NOT NULL,
 upi_id VARCHAR(190) NOT NULL DEFAULT '',
 payee_name VARCHAR(120) NOT NULL DEFAULT '',
 qr_file VARCHAR(255) NOT NULL DEFAULT '',
 label VARCHAR(150) NOT NULL DEFAULT '',
 status ENUM('active','disabled') NOT NULL DEFAULT 'active',
 created_at DATETIME NOT NULL,
 created_by INT UNSIGNED NULL,
 INDEX(status),
 CONSTRAINT fk_link_admin FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 link_id BIGINT UNSIGNED NOT NULL,
 customer_name VARCHAR(120) NOT NULL,
 phone VARCHAR(10) NOT NULL,
 email VARCHAR(190) NOT NULL,
 customer_remark TEXT NULL,
 amount DECIMAL(10,2) NOT NULL,
 utr VARCHAR(100) NULL,
 screenshot_file VARCHAR(255) NULL,
 payment_time DATETIME NULL,
 payment_remark TEXT NULL,
 status ENUM('submitted','confirmed','rejected') NOT NULL DEFAULT 'submitted',
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 INDEX(status), INDEX(phone), INDEX(created_at),
 CONSTRAINT fk_payment_link FOREIGN KEY (link_id) REFERENCES payment_links(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS admin_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 admin_id INT UNSIGNED NULL,
 event VARCHAR(180) NOT NULL,
 record_id BIGINT UNSIGNED NULL,
 ip_address VARCHAR(45) NULL,
 created_at DATETIME NOT NULL,
 INDEX(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional analytics/status extension is applied additively at runtime.
-- See migrations/002_analytics_and_status_tracking.sql.
