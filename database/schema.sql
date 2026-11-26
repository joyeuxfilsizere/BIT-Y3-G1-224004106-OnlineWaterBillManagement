-- ============================================================
-- ONLINE WATER BILL MANAGEMENT SYSTEM
-- File: database/schema.sql
-- Student: IZERE JOYEUX FILS
-- Registration Number: 224004106
-- Project Number: 45 - Group 1
--
-- This file creates the database and the FOUR assigned tables:
--   1. users
--   2. customers
--   3. meter_readings
--   4. bills
--
-- How to run (XAMPP / phpMyAdmin):
--   1. Start Apache and MySQL in the XAMPP Control Panel.
--   2. Open http://localhost/phpmyadmin
--   3. Click the "Import" tab and choose this file.
--
-- How to run (command line):
--   C:\xampp\mysql\bin\mysql.exe -u root -e "source C:/xampp/htdocs/waterBill/database/schema.sql"
--
-- WARNING: This file DROPS the four tables if they already exist,
-- so it gives you a clean database every time you run it.
-- Run it only when you are ready to reset the project data.
-- ============================================================

CREATE DATABASE IF NOT EXISTS water_bill_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE water_bill_management;

SET NAMES utf8mb4;

-- We switch off foreign key checks only while dropping old tables,
-- because a table that still has foreign keys cannot be dropped in any order.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bills;
DROP TABLE IF EXISTS meter_readings;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;


-- ------------------------------------------------------------
-- TABLE 1: users
-- Purpose: stores every login account (administrator, staff, customer).
-- role controls page access; account_status keeps public staff signups
-- locked until an administrator approves them.
-- password_hash stores the result of PHP's password_hash() function.
-- We never store the real password.
-- ------------------------------------------------------------
CREATE TABLE users (
    user_id       INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)     NOT NULL,
    email         VARCHAR(100)    NOT NULL,
    password_hash VARCHAR(255)    NOT NULL,
    role          ENUM('admin', 'staff', 'customer') NOT NULL DEFAULT 'customer',
    account_status ENUM('Pending', 'Active', 'Rejected') NOT NULL DEFAULT 'Active',
    created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),

    -- Two users cannot share a username or an email address.
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),

    -- A small index to make "count users by role" and role checks faster.
    KEY idx_users_role (role)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci
  COMMENT = 'Login accounts for administrators, staff and customers';


-- ------------------------------------------------------------
-- TABLE 2: customers
-- Purpose: stores the water customer records (name, meter, address).
--
-- user_id is an EXTRA column that connects a customer record to a
-- customer login account in the users table. It is nullable because
-- an administrator may register a customer before creating a login
-- for them. It is unique so one login belongs to at most one customer.
--
-- meter_no is UNIQUE because every water meter has its own number.
-- ------------------------------------------------------------
CREATE TABLE customers (
    customer_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NULL,
    full_name   VARCHAR(100) NOT NULL,
    meter_no    VARCHAR(30)  NOT NULL,
    address     VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (customer_id),

    UNIQUE KEY uq_customers_meter_no (meter_no),
    UNIQUE KEY uq_customers_user_id (user_id),

    KEY idx_customers_full_name (full_name),

    -- If a customer login account is deleted, the customer record stays,
    -- but user_id becomes NULL (ON DELETE SET NULL).
    CONSTRAINT fk_customers_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON DELETE SET NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci
  COMMENT = 'Water customers and their meter details';


-- ------------------------------------------------------------
-- TABLE 3: meter_readings
-- Purpose: stores the water consumption recorded by staff.
--
-- customer_id -> the customer whose meter was read.
-- reader_id   -> the staff user who recorded the reading.
--
-- units_used is DECIMAL because water units may have decimals.
-- UNSIGNED helps stop negative values at database level, and the
-- PHP code also validates that units_used is zero or greater.
--
-- The unique key (customer_id, reading_date) stops staff from
-- recording two readings for the same customer on the same day.
-- ------------------------------------------------------------
CREATE TABLE meter_readings (
    reading_id   INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    customer_id  INT UNSIGNED   NOT NULL,
    reading_date DATE           NOT NULL,
    units_used   DECIMAL(10, 2) UNSIGNED NOT NULL,
    reader_id    INT UNSIGNED   NOT NULL,
    created_at   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (reading_id),

    UNIQUE KEY uq_readings_customer_date (customer_id, reading_date),

    KEY idx_readings_reader (reader_id),
    KEY idx_readings_date (reading_date),

    CONSTRAINT fk_readings_customer
        FOREIGN KEY (customer_id) REFERENCES customers (customer_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_readings_reader
        FOREIGN KEY (reader_id) REFERENCES users (user_id)
        ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci
  COMMENT = 'Water meter readings recorded by staff';


-- ------------------------------------------------------------
-- TABLE 4: bills
-- Purpose: stores the bill generated from a meter reading.
--
-- reading_id is an EXTRA column that points to the exact reading
-- used to create the bill. This is how the bill can show the water
-- consumption (meter_readings.units_used) without guessing.
-- One reading can produce only one bill, so reading_id is UNIQUE.
--
-- billing_month is stored as text in YYYY-MM format, for example
-- '2026-11'. This is easy to display and easy to compare.
--
-- The unique key (customer_id, billing_month) prevents two bills
-- for the same customer in the same month.
--
-- status values:
--   Unpaid  = bill is waiting for payment
--   Paid    = bill has been paid
--   Overdue = bill is unpaid and its due date has passed
-- ------------------------------------------------------------
CREATE TABLE bills (
    bill_id       INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    customer_id   INT UNSIGNED    NOT NULL,
    reading_id    INT UNSIGNED    NOT NULL,
    billing_month CHAR(7)         NOT NULL,
    amount        DECIMAL(12, 2) UNSIGNED NOT NULL,
    status        ENUM('Unpaid', 'Paid', 'Overdue') NOT NULL DEFAULT 'Unpaid',
    due_date      DATE            NOT NULL,
    created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (bill_id),

    UNIQUE KEY uq_bills_customer_month (customer_id, billing_month),
    UNIQUE KEY uq_bills_reading (reading_id),

    KEY idx_bills_status (status),
    KEY idx_bills_due_date (due_date),

    CONSTRAINT fk_bills_customer
        FOREIGN KEY (customer_id) REFERENCES customers (customer_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_bills_reading
        FOREIGN KEY (reading_id) REFERENCES meter_readings (reading_id)
        ON DELETE RESTRICT
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci
  COMMENT = 'Water bills generated from meter readings';

-- End of schema.sql
