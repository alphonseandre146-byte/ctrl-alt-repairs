USE `ctrl+alt+repairs_db`;
CREATE TABLE IF NOT EXISTS systemx_appointments (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, appointment_date DATE NOT NULL, appointment_time TIME NOT NULL, service VARCHAR(100) NOT NULL, status VARCHAR(30) NOT NULL DEFAULT 'Requested', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
