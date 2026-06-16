CREATE DATABASE toll_db;

USE toll_db;

CREATE TABLE toll_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plate_number VARCHAR(20) NOT NULL,
    vehicle_type VARCHAR(50) NOT NULL,
    toll_fee DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(20) NOT NULL,
    date_passed DATETIME DEFAULT CURRENT_TIMESTAMP
);