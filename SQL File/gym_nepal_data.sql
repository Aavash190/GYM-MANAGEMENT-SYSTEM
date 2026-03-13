-- ============================================================
--  Gym Management System — Nepal Localized Data
--  Database: gym_nepal_data
--  Culturally rich Nepal data with famous Nepali names
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:45"; -- Nepal Standard Time (NST)

USE `gym_nepal_data`;

-- ============================================================
-- DROP EXISTING TABLES (to ensure new schema is applied)
-- ============================================================

DROP TABLE IF EXISTS `tblpayment`;
DROP TABLE IF EXISTS `tblbooking`;
DROP TABLE IF EXISTS `tbladdpackage`;
DROP TABLE IF EXISTS `tblpackage`;
DROP TABLE IF EXISTS `tblcategory`;
DROP TABLE IF EXISTS `tbluser`;
DROP TABLE IF EXISTS `tbltrainer`;
DROP TABLE IF EXISTS `tbladmin`;

-- ============================================================
-- TABLE STRUCTURES
-- ============================================================

CREATE TABLE `tbladmin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `mobile` varchar(45) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tblcategory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tblpackage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cate_id` varchar(45) DEFAULT NULL,
  `PackageName` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbladdpackage` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` varchar(45) DEFAULT NULL,
  `title_name` varchar(450) DEFAULT NULL,
  `package_type_id` varchar(45) DEFAULT NULL,
  `package_duration_months` varchar(45) DEFAULT NULL,
  `price` varchar(45) DEFAULT NULL,
  `upload_photo` varchar(450) DEFAULT NULL,
  `description` varchar(450) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbluser` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fname` varchar(45) DEFAULT NULL,
  `lname` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `mobile` varchar(45) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `state` varchar(45) DEFAULT NULL,
  `city` varchar(45) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tblbooking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` varchar(45) DEFAULT NULL,
  `userid` varchar(45) DEFAULT NULL,
  `booking_date` timestamp NULL DEFAULT current_timestamp(),
  `payment` varchar(45) DEFAULT NULL,
  `paymentType` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tblpayment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bookingID` varchar(45) DEFAULT NULL,
  `paymentType` varchar(45) DEFAULT NULL,
  `payment` varchar(45) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbltrainer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `specialization` varchar(200) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 1. ADMIN ACCOUNT
-- ============================================================

INSERT INTO `tbladmin` (`id`, `name`, `email`, `mobile`, `password`, `create_date`) VALUES
(1, 'Admin', 'admin@gmail.com', '9841000001', MD5('admin'), NOW());

-- ============================================================
-- 2. MEMBERSHIP CATEGORIES
-- ============================================================

INSERT INTO `tblcategory` (`id`, `category_name`, `status`) VALUES
(1, 'Strength Training',  '1'),
(2, 'Cardio & Endurance', '1'),
(3, 'Full Body Fitness',  '1');

-- ============================================================
-- 3. PACKAGE TYPES
-- ============================================================

INSERT INTO `tblpackage` (`id`, `cate_id`, `PackageName`) VALUES
(1, '1', 'Monthly'),
(2, '1', 'Quarterly'),
(3, '2', 'Monthly'),
(4, '3', 'Annual');

-- ============================================================
-- 4. PRICING PLANS
-- ============================================================

INSERT INTO `tbladdpackage` (`id`, `category_id`, `title_name`, `package_type_id`, `package_duration_months`, `price`, `upload_photo`, `description`, `create_date`) VALUES
(1, '1', 'Kathmandu Starter Pack', '1', '1', '1500',  NULL,
 'Gym equipment access\nPersonal locker\nFitness assessment\nChange rooms',
 NOW()),
(2, '1', 'Everest Elite Retreat',  '1', '3', '5000',  NULL,
 'Unlimited gym access\nPersonal trainer (6 sessions)\nNutrition plan\nFree fitness gear',
 NOW()),
(3, '2', 'Lalitpur Cardio Blast',  '1', '1', '3000',  NULL,
 'All cardio machines\nGroup Zumba & aerobics\nStepper & treadmill\nFitness tracking app',
 NOW()),
(4, '3', 'Pokhara Annual Pro',     '1', '12', '15000', NULL,
 'Full year unlimited access\nAll group classes\nPriority trainer booking\nFree gym kit & water bottle',
 NOW());

-- ============================================================
-- 5. MEMBERS
-- ============================================================

INSERT INTO `tbluser` (`id`, `fname`, `lname`, `email`, `mobile`, `password`, `state`, `city`, `address`, `create_date`) VALUES
(1, 'Nirmal',   'Purja',    'nirmal.purja@gmail.com',    '9841111111', MD5('Nepal@123'), 'Bagmati',   'Kathmandu', 'Thamel, Kathmandu-29',          NOW()),
(2, 'Pasang',   'Sherpa',   'pasang.sherpa@gmail.com',   '9851222222', MD5('Nepal@123'), 'Bagmati',   'Lalitpur',  'Patan Dhoka, Lalitpur-1',       NOW()),
(3, 'Dayahang', 'Rai',      'dayahang.rai@gmail.com',    '9861333333', MD5('Nepal@123'), 'Koshi',     'Dharan',    'Bhanu Chowk, Dharan-3',         NOW()),
(4, 'Priyanka', 'Karki',    'priyanka.karki@gmail.com',  '9801444444', MD5('Nepal@123'), 'Bagmati',   'Kathmandu', 'Baneshwor, Kathmandu-10',       NOW()),
(5, 'Bhuwan',   'KC',       'bhuwan.kc@gmail.com',       '9821555555', MD5('Nepal@123'), 'Gandaki',   'Pokhara',   'Lakeside, Pokhara-6',           NOW()),
(6, 'Sushant',  'KC',       'sushant.kc@gmail.com',      '9841666666', MD5('Nepal@123'), 'Bagmati',   'Kathmandu', 'Naxal, Kathmandu-1',            NOW()),
(7, 'Manisha',  'Koirala',  'manisha.koirala@gmail.com', '9851777777', MD5('Nepal@123'), 'Gandaki',   'Pokhara',   'Birendra Chowk, Pokhara-1',     NOW()),
(8, 'Tenzing',  'Sherpa',   'tenzing.sherpa@gmail.com',  '9861888888', MD5('Nepal@123'), 'Koshi',     'Namche',    'Namche Bazaar, Solukhumbu-1',   NOW());

-- ============================================================
-- 6. GYM COACHES
-- ============================================================

INSERT INTO `tbltrainer` (`id`, `name`, `specialization`, `mobile`, `email`, `create_date`) VALUES
(1, 'Deepak Bista',        'Strength & Conditioning',  '9841100001', 'deepak@elitegym.com.np',   NOW()),
(2, 'Mira Rai',            'Cardio, Running & HIIT',   '9851200002', 'mira@elitegym.com.np',     NOW()),
(3, 'Phupu Sherpa',        'Yoga & Flexibility',       '9861300003', 'phupu@elitegym.com.np',    NOW()),
(4, 'Gyanendra Malla',     'CrossFit & Functional',    '9801400004', 'gyanendra@elitegym.com.np',NOW()),
(5, 'Sompal Kami',         'Agility & Speed' ,         '9811566778', 'sompal@elitegym.com.np',   NOW()),
(6, 'Sandeep Lamichhane',  'Spin & Core Stability',    '9801234567', 'sandeep@elitegym.com.np',  NOW()),
(7, 'Prince Dahal',        'Reflexes & Badminton',     '9843322110', 'prince@elitegym.com.np',   NOW()),
(8, 'Manita Shrestha',     'Judo & Self Defense',      '9811223344', 'manita@elitegym.com.np',   NOW()),
(9, 'Kushal Bhurtel',      'Power Hitting & Strength', '9855544332', 'kushal@elitegym.com.np',   NOW());

-- ============================================================
-- 7. BOOKINGS
-- ============================================================

INSERT INTO `tblbooking` (`id`, `package_id`, `userid`, `booking_date`, `payment`, `paymentType`) VALUES
(1, '1', '1', NOW(), '1500',  'Full Payment'),
(2, '2', '2', NOW(), '2500',  'Partial Payment'),
(3, '3', '3', NOW(), '3000',  'Full Payment'),
(4, '4', '4', NOW(), '7500',  'Partial Payment'),
(5, '1', '5', NOW(), '1500',  'Full Payment'),
(6, '2', '6', NOW(), '5000',  'Full Payment'),
(7, '3', '7', NOW(), '1500',  'Partial Payment'),
(8, '4', '8', NOW(), '15000', 'Full Payment');

-- ============================================================
-- 8. PAYMENTS
-- ============================================================

INSERT INTO `tblpayment` (`id`, `bookingID`, `paymentType`, `payment`, `payment_date`) VALUES
(1,  '1', 'Full Payment',    '1500',  NOW()),
(2,  '2', 'Partial Payment', '2500',  NOW()),
(3,  '2', 'Full Payment',    '2500',  NOW()),
(4,  '3', 'Full Payment',    '3000',  NOW()),
(5,  '4', 'Partial Payment', '7500',  NOW()),
(6,  '4', 'Full Payment',    '7500',  NOW()),
(7,  '5', 'Full Payment',    '1500',  NOW()),
(8,  '6', 'Full Payment',    '5000',  NOW()),
(9,  '7', 'Partial Payment', '1500',  NOW()),
(10, '8', 'Full Payment',    '15000', NOW());

-- ============================================================
-- RESET AUTO_INCREMENT
-- ============================================================

ALTER TABLE `tbladdpackage`  AUTO_INCREMENT = 5;
ALTER TABLE `tbladmin`       AUTO_INCREMENT = 2;
ALTER TABLE `tblbooking`     AUTO_INCREMENT = 9;
ALTER TABLE `tblcategory`    AUTO_INCREMENT = 4;
ALTER TABLE `tblpackage`     AUTO_INCREMENT = 5;
ALTER TABLE `tblpayment`     AUTO_INCREMENT = 11;
ALTER TABLE `tbluser`        AUTO_INCREMENT = 9;
ALTER TABLE `tbltrainer`    AUTO_INCREMENT = 10;

COMMIT;
