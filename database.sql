-- ============================================================
-- IT Accessories Tracking Management System - Database
-- Import this file in phpMyAdmin: Import tab > Choose file
-- After import, visit: http://localhost/it-tracker/setup.php
-- ============================================================

CREATE DATABASE IF NOT EXISTS `it_tracker`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `it_tracker`;

-- Admin Users
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(100) NOT NULL UNIQUE,
    `password`   VARCHAR(255) NOT NULL,
    `full_name`  VARCHAR(150),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Departments
CREATE TABLE IF NOT EXISTS `departments` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `department_name` VARCHAR(150) NOT NULL,
    `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departments` (`department_name`) VALUES
('Information Technology'),('Human Resources'),
('Finance & Accounts'),('Operations'),
('Marketing'),('Administration');

-- Floors
CREATE TABLE IF NOT EXISTS `floors` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `floor_name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `floors` (`floor_name`) VALUES
('Ground Floor'),('1st Floor'),('2nd Floor'),
('3rd Floor'),('4th Floor'),('5th Floor');

-- Employees
CREATE TABLE IF NOT EXISTS `employees` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `employee_name` VARCHAR(150) NOT NULL,
    `employee_id`   VARCHAR(50),
    `department_id` INT,
    `designation`   VARCHAR(150),
    `email`         VARCHAR(150),
    `phone`         VARCHAR(20),
    `status`        ENUM('Active','Inactive') DEFAULT 'Active',
    `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `employees`
  (`employee_name`,`employee_id`,`department_id`,`designation`,`email`,`phone`) VALUES
('John Smith','EMP001',1,'IT Manager','john@company.com','555-0101'),
('Sarah Johnson','EMP002',2,'HR Executive','sarah@company.com','555-0102'),
('Michael Brown','EMP003',3,'Accountant','michael@company.com','555-0103'),
('Emily Davis','EMP004',1,'System Admin','emily@company.com','555-0104'),
('Robert Wilson','EMP005',4,'Operations Head','robert@company.com','555-0105');

-- Products
CREATE TABLE IF NOT EXISTS `products` (
    `id`             INT AUTO_INCREMENT PRIMARY KEY,
    `product_name`   VARCHAR(200) NOT NULL,
    `category`       VARCHAR(100),
    `snid`           VARCHAR(100) UNIQUE,
    `serial_number`  VARCHAR(150) UNIQUE,
    `description`    TEXT,
    `status`         ENUM('Available','In Use','Repair','Retired') DEFAULT 'Available',
    `purchase_date`  DATE,
    `purchase_price` DECIMAL(10,2),
    `vendor`         VARCHAR(150),
    `remarks`        TEXT,
    `created_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products`
  (`product_name`,`category`,`snid`,`serial_number`,`description`,`status`,`purchase_date`,`purchase_price`,`vendor`) VALUES
('Dell Laptop XPS 15','Laptop','SNID-001','SN-DELL-XPS-001','Intel i7, 16GB RAM, 512GB SSD','In Use','2023-01-15',1200.00,'Dell Technologies'),
('HP LaserJet Printer','Printer','SNID-002','SN-HP-LJ-001','Color laser, 30ppm, Network','Available','2023-02-20',450.00,'HP Inc.'),
('Cisco IP Phone 7942','Phone','SNID-003','SN-CISCO-IP-001','VoIP desk phone, HD voice','In Use','2023-03-10',180.00,'Cisco Systems'),
('Samsung Monitor 27"','Monitor','SNID-004','SN-SAM-MON-001','4K UHD, 27-inch, IPS panel','Available','2023-04-05',350.00,'Samsung'),
('Logitech Keyboard MX','Keyboard','SNID-005','SN-LOG-KB-001','Wireless mechanical keyboard','Repair','2022-12-01',90.00,'Logitech'),
('APC UPS 1000VA','UPS','SNID-006','SN-APC-UPS-001','1000VA battery backup','Available','2023-05-01',220.00,'APC'),
('HP Desktop ProDesk','Desktop','SNID-007','SN-HP-DT-001','Intel i5, 8GB RAM, 256GB SSD','In Use','2023-01-20',800.00,'HP Inc.'),
('Epson Projector EB','Projector','SNID-008','SN-EPS-PROJ-001','4000 lumens, WXGA, HDMI','Available','2023-06-10',650.00,'Epson');

-- Product Issue (who has what)
CREATE TABLE IF NOT EXISTS `product_issue` (
    `id`                   INT AUTO_INCREMENT PRIMARY KEY,
    `product_id`           INT NOT NULL,
    `employee_id`          INT NOT NULL,
    `department_id`        INT,
    `floor_id`             INT,
    `location`             VARCHAR(200),
    `approved_by`          VARCHAR(150),
    `issue_date`           DATE NOT NULL,
    `return_date`          DATE,
    `expected_return_date` DATE,
    `status`               ENUM('Issued','Returned','Overdue') DEFAULT 'Issued',
    `purpose`              TEXT,
    `remarks`              TEXT,
    `issued_by`            INT,
    `created_at`           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`)    REFERENCES `products`(`id`)    ON DELETE CASCADE,
    FOREIGN KEY (`employee_id`)   REFERENCES `employees`(`id`)   ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`floor_id`)      REFERENCES `floors`(`id`)      ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `product_issue`
  (`product_id`,`employee_id`,`department_id`,`floor_id`,`location`,`approved_by`,`issue_date`,`status`,`purpose`) VALUES
(1,1,1,2,'IT Dept - Workstation A','IT Director','2023-05-01','Issued','Primary work laptop'),
(3,2,2,3,'HR Dept - Desk 5','HR Director','2023-05-10','Issued','Office communication'),
(7,4,1,2,'IT Dept - Server Room Desk','IT Manager','2023-05-15','Issued','System administration');

-- Product History (audit trail)
CREATE TABLE IF NOT EXISTS `product_history` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `product_id`    INT NOT NULL,
    `action`        VARCHAR(50),
    `action_detail` TEXT,
    `employee_id`   INT,
    `performed_by`  VARCHAR(150),
    `action_date`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `product_history` (`product_id`,`action`,`action_detail`,`performed_by`) VALUES
(1,'Added','Product added to system','System Admin'),
(2,'Added','Product added to system','System Admin'),
(3,'Added','Product added to system','System Admin'),
(1,'Issued','Issued to John Smith','System Admin'),
(3,'Issued','Issued to Sarah Johnson','System Admin');

-- DONE! Now run: http://localhost/it-tracker/setup.php
