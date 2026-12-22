-- Create LifeFlow database
CREATE DATABASE IF NOT EXISTS lifeflow_app_db;
USE lifeflow_app_db;

-- Drop old tables before recreating
DROP TABLE IF EXISTS emergency_broadcasts;
DROP TABLE IF EXISTS blood_requests;
DROP TABLE IF EXISTS blood_inventory;
DROP TABLE IF EXISTS users;

-- Users table for Patient, BloodBank, and Admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    role ENUM('Patient', 'BloodBank', 'Admin') NOT NULL,
    blood_group VARCHAR(5) DEFAULT NULL,
    location VARCHAR(120) DEFAULT 'Dhaka',
    password VARCHAR(255) NOT NULL,
    status ENUM('Active', 'Suspended') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Blood Inventory table (BloodBank manages -> Patient searches -> Admin monitors)
CREATE TABLE blood_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blood_bank_id INT NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    units INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bank_group (blood_bank_id, blood_group),
    FOREIGN KEY (blood_bank_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Blood Requests table (Patient creates -> Admin verifies -> BloodBank fulfills)
CREATE TABLE blood_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    blood_bank_id INT NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    units INT NOT NULL,
    urgency ENUM('Normal', 'Critical') NOT NULL DEFAULT 'Normal',
    notes VARCHAR(255) DEFAULT '',
    status ENUM('Pending', 'Verified', 'Fulfilled', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (blood_bank_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Emergency Broadcasts table (BloodBank posts -> Patient views -> Admin moderates)
CREATE TABLE emergency_broadcasts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    blood_bank_id INT NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    title VARCHAR(120) NOT NULL,
    message VARCHAR(255) NOT NULL,
    status ENUM('Active', 'Resolved') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (blood_bank_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert 12 sample users (4 per role) with hashed passwords
INSERT INTO users (name, phone, email, username, role, blood_group, location, password, status) VALUES
-- 4 Patients (IDs 1-4)
('Rahim Ahmed', '01711000001', 'rahim@lifeflow.org', 'rahim1234', 'Patient', 'O+', 'Dhanmondi, Dhaka', '$2y$10$k9EovMz7TaWv3UuNj6dPXu/IJJ8Tr0HbnIQKDrt6Bq7T3fAm0XVy2', 'Active'),
('Karim Hossain', '01711000002', 'karim@lifeflow.org', 'karim1234', 'Patient', 'A+', 'Mirpur, Dhaka', '$2y$10$EcZ1DsK9KlJMsuFHzCEF6.msWcVmrNngCOzXdshG67qCuMehJnIAC', 'Active'),
('Nusrat Jahan', '01711000003', 'nusrat@lifeflow.org', 'nusrat1234', 'Patient', 'B+', 'Uttara, Dhaka', '$2y$10$eBnBH6338/CR.himqIoBlOvuTWxgqCjmjH/bomeqA6VqMGfLSBcLS', 'Active'),
('Mitu Akter', '01711000004', 'mitu@lifeflow.org', 'mitu1234', 'Patient', 'AB+', 'Banani, Dhaka', '$2y$10$eOkiKoeY23S8Q5k8rNK3J.6AopwcabSm.lI9T5xXl6J1eTaydzWx2', 'Active'),

-- 4 Blood Banks (IDs 5-8)
('Dhaka Medical Blood Bank', '01811000005', 'dmcbank@lifeflow.org', 'dmcbank1234', 'BloodBank', NULL, 'Shahbag, Dhaka', '$2y$10$/fH.epFmcLXCyGBk78RllOzcsBQAhg8cphER6F/K1LmO7qxoy8fc6', 'Active'),
('Square Hospital Blood Bank', '01811000006', 'square@lifeflow.org', 'square1234', 'BloodBank', NULL, 'Panthapath, Dhaka', '$2y$10$1HRV3ygMjDz5S8VfZAulZem4FGXCrIjMUP43IfQ5zM.5wX8GYh9RS', 'Active'),
('Red Crescent Blood Center', '01811000007', 'redcres@lifeflow.org', 'redcres1234', 'BloodBank', NULL, 'Mohammadpur, Dhaka', '$2y$10$TnoaTqus7bBaz8Qqy84doOZ/bBeP6ZX5zLvN5ajxElF/33oD6ItAe', 'Active'),
('Quantum Blood Lab', '01811000008', 'quantum@lifeflow.org', 'quantum1234', 'BloodBank', NULL, 'Shantinagar, Dhaka', '$2y$10$dL0eIJnaNvY1.TOaQs09ZuBo01dtrPg.wiNzXM82ITTpNoSIi6nHy', 'Active'),

-- 4 Admins (IDs 9-12)
('Tanvir Hosen', '01911000009', 'tanvir@lifeflow.org', 'tanvir1234', 'Admin', 'O+', 'Dhaka', '$2y$10$2AAAYKdxwdQpCFSAv4zA9ulxjyN4IuEXl5OtgJgHpBvZDEHh3rPtC', 'Active'),
('System Admin', '01911000010', 'admin@lifeflow.org', 'admin1234', 'Admin', 'A+', 'Dhaka', '$2y$10$3DANqUsvaISnZnug9.hKXuEUZQHcU7SB6sGhxxRXK9L28P5PakjW.', 'Active'),
('Nadia Islam', '01911000011', 'nadia@lifeflow.org', 'nadia1234', 'Admin', 'B+', 'Dhaka', '$2y$10$MLSq2du9l0X9WPiXSmBqaOPfabpYwmz6hX.yJqg2RkzvJaKUZqByu', 'Active'),
('Rifat Rahman', '01911000012', 'rifat@lifeflow.org', 'rifat1234', 'Admin', 'AB+', 'Dhaka', '$2y$10$37Oi9eUPLHU47Al5AqmhC.tBVSjoKh3zKxYN7VVT/JO6gElqrbm6C', 'Active');

-- Blood Inventory across all 4 Blood Banks (covering all 8 blood groups)
INSERT INTO blood_inventory (blood_bank_id, blood_group, units) VALUES
(5, 'O+', 14), (5, 'A+', 10), (5, 'B+', 8), (5, 'AB-', 3),
(6, 'O-', 6),  (6, 'A-', 5),  (6, 'B+', 11), (6, 'AB+', 7),
(7, 'O+', 12), (7, 'B-', 4),  (7, 'A+', 9),  (7, 'O-', 5),
(8, 'AB+', 8), (8, 'O+', 9),  (8, 'A-', 4),  (8, 'B-', 3);

-- Blood Requests linking Patients (1-4) <-> Blood Banks (5-8) <-> Admin verification
INSERT INTO blood_requests (patient_id, blood_bank_id, blood_group, units, urgency, notes, status) VALUES
(1, 5, 'O+', 2, 'Critical', 'Emergency surgery at DMC Ward 4', 'Pending'),
(2, 6, 'A-', 1, 'Normal', 'Scheduled transfusion at Square Hospital', 'Verified'),
(3, 7, 'B+', 2, 'Critical', 'Urgent ward request at Mohammadpur Clinic', 'Pending'),
(4, 8, 'AB+', 1, 'Normal', 'Completed blood support at Shantinagar', 'Fulfilled');

-- Emergency Broadcasts posted by Blood Banks
INSERT INTO emergency_broadcasts (blood_bank_id, blood_group, title, message, status) VALUES
(5, 'AB-', 'Low AB- Reserve Alert', 'Only 3 units of AB- available at Dhaka Medical Blood Bank. Coordinate transfers early.', 'Active'),
(6, 'O-', 'Critical O- Emergency Notice', 'High demand for O- universal donor units at Square Hospital Blood Bank today.', 'Active');
