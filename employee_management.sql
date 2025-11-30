-- Drop and recreate database for clean setup
DROP DATABASE IF EXISTS employee_management;
CREATE DATABASE employee_management;
USE employee_management;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Employees table
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    department VARCHAR(50) NOT NULL,
    position VARCHAR(50) NOT NULL,
    date_hired DATE NOT NULL
);

-- Sample employee data
INSERT INTO employees (name,email,phone,department,position,date_hired)
VALUES 
('John Doe','john@example.com','0788123456','HR','Manager','2020-05-01'),
('Alice Smith','alice@example.com','0788765432','IT','Developer','2021-03-15'),
('Bob Johnson','bob@example.com','0788234567','Finance','Accountant','2019-07-22'),
('Emma Williams','emma@example.com','0788345678','Marketing','Executive','2022-01-10');
