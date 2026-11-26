-- ============================================================
-- ONLINE WATER BILL MANAGEMENT SYSTEM
-- File: database/seed.sql
-- Student: IZERE JOYEUX FILS
-- Registration Number: 224004106
-- Project Number: 45 - Group 1
--
-- This file fills the database with sample demonstration data.
-- Run database/schema.sql FIRST, then run this file.
--
-- The sample amount for every bill uses the demonstration tariff
-- of 500 RWF per water unit. The tariff itself is stored in
-- config/config.php (created in Phase 2), not in the database.
--
-- Sample account password_hash values are generated with PHP
-- password_hash(). Set private local demo passwords before use;
-- do not add plaintext passwords to this file or version control.
-- ============================================================

USE water_bill_management;

SET NAMES utf8mb4;

-- Make the file safe to run more than once.
-- Delete child rows first so foreign keys are never broken.
DELETE FROM bills;
DELETE FROM meter_readings;
DELETE FROM customers;
DELETE FROM users;

ALTER TABLE bills          AUTO_INCREMENT = 1;
ALTER TABLE meter_readings AUTO_INCREMENT = 1;
ALTER TABLE customers      AUTO_INCREMENT = 1;
ALTER TABLE users          AUTO_INCREMENT = 1;


-- ------------------------------------------------------------
-- 1. USERS (6 accounts: 1 administrator, 1 staff, 4 customers)
-- ------------------------------------------------------------
INSERT INTO users (user_id, username, email, password_hash, role, created_at) VALUES
(1, 'admin',     'admin@waterbill.local',     '$2y$10$1QglJseZQFu.QJ.sx/gzSOEzf6Nf6CreKJeFraOKTJLcmB37FKu2u', 'admin',    '2026-01-10 09:00:00'),
(2, 'staff1',    'staff1@waterbill.local',    '$2y$10$wwKxSiAAdNKLiyZqoq5qsOPHqsJjKe.BBMGnZwGFUobx3OybeT7qm', 'staff',    '2026-01-10 09:15:00'),
(3, 'customer1', 'customer1@waterbill.local', '$2y$10$p58ajRSaY2zlE/n2QSZw.ukKPlhTw4w9suxodI5Yg6NaxHLBSd9f6', 'customer', '2026-01-15 10:00:00'),
(4, 'customer2', 'customer2@waterbill.local', '$2y$10$GYRPLvEj9tsQjmbsRd6Pze96VGsrKtJpfAc4uIcE.0Ofx53hwFiou', 'customer', '2026-01-20 11:00:00'),
(5, 'customer3', 'customer3@waterbill.local', '$2y$10$towFdznWyI87yuz87XYCCehGcylSb9P/OhEchEzl2WyoYw5dImcme', 'customer', '2026-02-01 08:30:00'),
(6, 'customer4', 'customer4@waterbill.local', '$2y$10$53.Ifs2KAIg2m0GTog8fje346ZD2tgSH5rZn4w.cgEk/xySaeP0fK', 'customer', '2026-02-10 14:00:00');


-- ------------------------------------------------------------
-- 2. CUSTOMERS (linked to their customer login accounts)
-- ------------------------------------------------------------
INSERT INTO customers (customer_id, user_id, full_name, meter_no, address, created_at) VALUES
(1, 3, 'Jean Claude Niyonsaba', 'WTR-2026-001', 'KG 15 Ave, House 12, Nyarugenge, Kigali', '2026-01-15 10:05:00'),
(2, 4, 'Aline Uwase',           'WTR-2026-002', 'KN 3 Rd, House 45, Nyarugenge, Kigali',   '2026-01-20 11:05:00'),
(3, 5, 'Eric Mugisha',          'WTR-2026-003', 'KG 11 Ave, House 8, Gasabo, Kigali',      '2026-02-01 08:35:00'),
(4, 6, 'Diane Mukamana',        'WTR-2026-004', 'KK 20 St, House 33, Kicukiro, Kigali',    '2026-02-10 14:05:00');


-- ------------------------------------------------------------
-- 3. METER READINGS (all recorded by staff user_id = 2)
-- units_used is the water consumption for that reading.
-- ------------------------------------------------------------
INSERT INTO meter_readings (reading_id, customer_id, reading_date, units_used, reader_id) VALUES
-- Jean Claude Niyonsaba (customer 1)
(1,  1, '2026-07-05', 12.00, 2),
(2,  1, '2026-08-05', 15.00, 2),
(3,  1, '2026-09-05', 10.00, 2),
(4,  1, '2026-10-05', 18.00, 2),
(5,  1, '2026-11-05', 14.00, 2),
-- Aline Uwase (customer 2)
(6,  2, '2026-09-07',  8.00, 2),
(7,  2, '2026-10-07', 11.00, 2),
(8,  2, '2026-11-07',  9.00, 2),
-- Eric Mugisha (customer 3)
(9,  3, '2026-10-09', 20.00, 2),
(10, 3, '2026-11-09', 16.00, 2),
-- Diane Mukamana (customer 4)
(11, 4, '2026-11-10',  6.00, 2);


-- ------------------------------------------------------------
-- 4. BILLS
-- amount = units_used x 500 RWF (the sample tariff)
--
-- Examples:
--   reading 1: 12 units x 500 = 6,000   (Paid)
--   reading 4: 18 units x 500 = 9,000   (Overdue)
--   reading 5: 14 units x 500 = 7,000   (Unpaid, current month)
-- ------------------------------------------------------------
INSERT INTO bills (bill_id, customer_id, reading_id, billing_month, amount, status, due_date) VALUES
-- Jean Claude Niyonsaba (customer 1)
(1,  1, 1,  '2026-07',  6000.00, 'Paid',    '2026-07-31'),
(2,  1, 2,  '2026-08',  7500.00, 'Paid',    '2026-08-31'),
(3,  1, 3,  '2026-09',  5000.00, 'Paid',    '2026-09-30'),
(4,  1, 4,  '2026-10',  9000.00, 'Overdue', '2026-10-31'),
(5,  1, 5,  '2026-11',  7000.00, 'Unpaid',  '2026-11-30'),
-- Aline Uwase (customer 2)
(6,  2, 6,  '2026-09',  4000.00, 'Paid',    '2026-09-30'),
(7,  2, 7,  '2026-10',  5500.00, 'Paid',    '2026-10-31'),
(8,  2, 8,  '2026-11',  4500.00, 'Unpaid',  '2026-11-30'),
-- Eric Mugisha (customer 3)
(9,  3, 9,  '2026-10', 10000.00, 'Overdue', '2026-10-31'),
(10, 3, 10, '2026-11',  8000.00, 'Unpaid',  '2026-11-30'),
-- Diane Mukamana (customer 4)
(11, 4, 11, '2026-11',  3000.00, 'Unpaid',  '2026-11-30');


-- ------------------------------------------------------------
-- QUICK CHECK QUERIES
-- These only READ data. They help you prove that the seed worked.
-- ------------------------------------------------------------
SELECT 'users'          AS table_name, COUNT(*) AS total_rows FROM users
UNION ALL
SELECT 'customers',      COUNT(*) FROM customers
UNION ALL
SELECT 'meter_readings', COUNT(*) FROM meter_readings
UNION ALL
SELECT 'bills',          COUNT(*) FROM bills;

-- Join check: bills with customer name, meter number and consumption.
SELECT
    b.bill_id,
    c.full_name,
    c.meter_no,
    b.billing_month,
    r.units_used,
    b.amount,
    b.status,
    b.due_date
FROM bills b
JOIN customers c      ON c.customer_id = b.customer_id
JOIN meter_readings r ON r.reading_id  = b.reading_id
ORDER BY b.billing_month DESC, c.full_name ASC;

-- Total billed amount (only Paid bills should be counted as income).
SELECT
    status,
    COUNT(*)      AS number_of_bills,
    SUM(amount)   AS total_amount
FROM bills
GROUP BY status
ORDER BY status;

-- End of seed.sql
