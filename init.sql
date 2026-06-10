-- QMS minimal schema
CREATE DATABASE IF NOT EXISTS qms DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qms;

CREATE TABLE IF NOT EXISTS branches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(128) NOT NULL,
  code VARCHAR(16) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  branch_id INT NOT NULL,
  name VARCHAR(128) NOT NULL,
  prefix VARCHAR(8) DEFAULT 'A',
  priority TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS counters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  branch_id INT NOT NULL,
  name VARCHAR(64) NOT NULL,
  active TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS queues (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  branch_id INT NOT NULL,
  service_id INT NOT NULL,
  number INT NOT NULL,
  prefix VARCHAR(8) DEFAULT 'A',
  ticket VARCHAR(32) NOT NULL UNIQUE,
  status ENUM('waiting','called','served','skipped','cancelled') DEFAULT 'waiting',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  called_at TIMESTAMP NULL,
  served_at TIMESTAMP NULL,
  INDEX (branch_id, service_id, status),
  FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Seed a default branch and service
INSERT INTO branches (name, code) VALUES ('Main Branch', 'MAIN') ON DUPLICATE KEY UPDATE name=name;
INSERT INTO services (branch_id, name, prefix) VALUES (1, 'General Service', 'A') ON DUPLICATE KEY UPDATE name=name;
INSERT INTO counters (branch_id, name) VALUES (1, 'Counter 1') ON DUPLICATE KEY UPDATE name=name;
