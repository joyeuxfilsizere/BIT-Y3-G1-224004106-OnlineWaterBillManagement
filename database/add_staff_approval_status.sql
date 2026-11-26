USE water_bill_management;

ALTER TABLE users
    ADD COLUMN account_status ENUM('Pending', 'Active', 'Rejected')
        NOT NULL DEFAULT 'Active'
        AFTER role;
