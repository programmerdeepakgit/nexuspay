-- NEXUS PAY extension migration 002
-- Safe additive migration. Runtime installer also applies these additions lazily.
CREATE TABLE IF NOT EXISTS payment_analytics (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 link_id BIGINT UNSIGNED NOT NULL,
 event_type ENUM('visit','checkout_start','submission','approved') NOT NULL,
 event_day DATE NOT NULL,
 created_at DATETIME NOT NULL,
 INDEX(link_id,event_type), INDEX(event_day),
 CONSTRAINT fk_analytics_link FOREIGN KEY(link_id) REFERENCES payment_links(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE payments ADD COLUMN public_ref_hash CHAR(64) NULL UNIQUE;
