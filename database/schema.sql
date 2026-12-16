-- Database for the Mental Health Site.
-- Rebuilt from the queries in the PHP files (the repo had no SQL dump).
-- Loaded automatically by Docker / Codespaces; in phpMyAdmin you can import it by hand.

CREATE DATABASE IF NOT EXISTS trial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trial;

-- Patients. Written by two forms with different fields:
--   createacount.php -> fname, lname, username, dob, password ...
--   add_users.php / edit_users.php (admin) -> names, age, dor, concern, location ...
-- so every column is nullable.
CREATE TABLE IF NOT EXISTS users (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  fname     VARCHAR(100) NULL,
  lname     VARCHAR(100) NULL,
  names     VARCHAR(200) NULL,
  username  VARCHAR(100) NULL,
  password  VARCHAR(255) NULL,
  dob       DATE NULL,
  contact   VARCHAR(30)  NULL,
  email     VARCHAR(150) NULL,
  gender    VARCHAR(20)  NULL,
  age       VARCHAR(20)  NULL,
  dor       VARCHAR(50)  NULL,
  concern   VARCHAR(255) NULL,
  location  TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin accounts (login here lands on dashboard.php)
CREATE TABLE IF NOT EXISTS createaccount (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  fname     VARCHAR(100),
  lname     VARCHAR(100),
  contact   VARCHAR(30),
  email     VARCHAR(150),
  gender    VARCHAR(20),
  username  VARCHAR(100),
  dob       DATE,
  password  VARCHAR(255)
);

-- Psychiatrist sign-ups (Psychaistrists/psychform.php)
CREATE TABLE IF NOT EXISTS tryp (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  fname     VARCHAR(100),
  lname     VARCHAR(100),
  contact   VARCHAR(30),
  email     VARCHAR(150),
  gender    VARCHAR(20),
  rcenter   VARCHAR(150),
  password  VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS psychiatrists (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  names     VARCHAR(200),
  contact   VARCHAR(30),
  email     VARCHAR(150),
  gender    VARCHAR(20),
  rcenter   VARCHAR(150),
  expertise VARCHAR(150),
  location  TEXT
);

CREATE TABLE IF NOT EXISTS rcenters (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  rnames    VARCHAR(200),
  contact   VARCHAR(30),
  email     VARCHAR(150),
  dol       VARCHAR(50),
  address   TEXT
);

-- ---------- Demo data (fake) ----------
-- Patient login  -> username: demo   password: demo123   (lands on home.php)
-- Admin login    -> username: admin  password: admin123  (lands on dashboard.php)
-- Passwords are MD5 because that is what process.php checks.
INSERT INTO users (fname, lname, username, password, dob, contact, email, gender)
VALUES ('Demo', 'Patient', 'demo', MD5('demo123'), '1998-05-12', '0700000000', 'demo@example.com', 'Female');

INSERT INTO users (names, contact, email, gender, age, dor, concern, location) VALUES
('Jane Example', '0700000001', 'jane@example.com', 'Female', '25-34', '2026-11-02', 'Anxiety', 'Kampala'),
('John Example', '0700000002', 'john@example.com', 'Male',   '35-44', '2026-11-20', 'Depression', 'Entebbe');

INSERT INTO createaccount (fname, lname, contact, email, gender, username, dob, password)
VALUES ('Site', 'Admin', '0700000009', 'admin@example.com', 'Male', 'admin', '1990-01-01', MD5('admin123'));

INSERT INTO rcenters (rnames, contact, email, dol, address) VALUES
('Hope Recovery Centre', '0700000101', 'hope@example.com', '2015', 'Plot 1, Example Road, Kampala'),
('Serenity Wellness',    '0700000102', 'serenity@example.com', '2019', 'Example Street, Jinja');

INSERT INTO psychiatrists (names, contact, email, gender, rcenter, expertise, location) VALUES
('Dr. A. Example', '0700000201', 'a.example@example.com', 'Female', 'Hope Recovery Centre', 'Clinical psychiatry', 'Kampala'),
('Dr. B. Example', '0700000202', 'b.example@example.com', 'Male', 'Serenity Wellness', 'Addiction', 'Jinja');

-- Appointment requests (requestappointment.php)
CREATE TABLE IF NOT EXISTS appointments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  fname      VARCHAR(100),
  lname      VARCHAR(100),
  contact    VARCHAR(30),
  email      VARCHAR(150),
  gender     VARCHAR(20),
  dob        DATE NULL,
  appt_date  DATE,
  appt_time  TIME,
  reason     TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
