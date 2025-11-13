-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `symptom_checker` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `symptom_checker`;

-- Create the `users` table
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150),
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create the `conditions` table
CREATE TABLE `conditions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `red_flags` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create the `symptoms` table
CREATE TABLE `symptoms` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `symptom` VARCHAR(255) NOT NULL UNIQUE,
  `normalized` VARCHAR(255)
) ENGINE=InnoDB;

-- Create the mapping table
CREATE TABLE `symptom_condition_map` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `symptom_id` INT NOT NULL,
  `condition_id` INT NOT NULL,
  `weight` FLOAT DEFAULT 0.5,
  FOREIGN KEY (`symptom_id`) REFERENCES `symptoms`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`condition_id`) REFERENCES `conditions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Create the user input history table
CREATE TABLE `user_symptoms` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT,
  `raw_text` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Create the predictions table
CREATE TABLE `predictions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_symptom_id` INT NOT NULL,
  `condition_id` INT NOT NULL,
  `score` FLOAT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_symptom_id`) REFERENCES `user_symptoms`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`condition_id`) REFERENCES `conditions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE `prediction_feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_symptom_id` INT NOT NULL,
  `user_id` INT,
  `is_helpful` BOOLEAN NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_symptom_id`) REFERENCES `user_symptoms`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insert some sample data
INSERT INTO `conditions` (`name`, `description`) VALUES
('Common Cold', 'Viral upper respiratory infection with mild symptoms'),
('Influenza', 'Flu — systemic viral infection with fever, body ache'),
('Migraine', 'Neurological headache disorder');

INSERT INTO `symptoms` (`symptom`, `normalized`) VALUES
('fever', 'fever'),
('cough', 'cough'),
('sore throat', 'sore throat'),
('headache', 'headache'),
('nausea', 'nausea');

-- Note: In a fresh setup, the IDs will be 1, 2, 3...
-- If you run this on an existing DB, IDs might differ.
INSERT INTO `symptom_condition_map` (`symptom_id`, `condition_id`, `weight`) VALUES
(1, 1, 0.6), (2, 1, 0.6), (3, 1, 0.4), -- Common Cold
(1, 2, 0.8), (2, 2, 0.7), (4, 2, 0.3), -- Influenza
(4, 3, 0.95), (5, 3, 0.3); -- Migraine