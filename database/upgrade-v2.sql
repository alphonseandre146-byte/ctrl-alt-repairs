USE `ctrl+alt+repairs_db`;
CREATE TABLE IF NOT EXISTS admin_users (user_id INT PRIMARY KEY, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS message_states (message_id INT PRIMARY KEY, state VARCHAR(20) NOT NULL, FOREIGN KEY(message_id) REFERENCES messages(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS repair_notes (request_id INT PRIMARY KEY, note TEXT NOT NULL, FOREIGN KEY(request_id) REFERENCES service_requests(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS booking_slots (day DATE NOT NULL, slot TIME NOT NULL, appointment_id INT UNIQUE NULL, blocked BOOLEAN NOT NULL DEFAULT FALSE, PRIMARY KEY(day,slot), FOREIGN KEY(appointment_id) REFERENCES systemx_appointments(id) ON DELETE SET NULL) ENGINE=InnoDB;
-- Existing legacy requests are retained; reserve their slots conservatively.
INSERT IGNORE INTO booking_slots(day,slot,appointment_id) SELECT appointment_date,appointment_time,MIN(id) FROM systemx_appointments WHERE status IN ('Requested','Confirmed') GROUP BY appointment_date,appointment_time;
