-- =====================================================
-- Grace Assemblies of God, Anhwiaso — Church Portal
-- Database Schema (Phase 1: Members + Contributions)
-- =====================================================
-- Import via phpMyAdmin, or:
--   mysql -u root -p < database.sql
-- =====================================================

CREATE DATABASE IF NOT EXISTS church_portal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE church_portal;

-- ---------------------------------------------------
-- Admin / staff users (login-protected area)
-- role: 'super_admin' = full access (church office)
--       'department_admin' = scoped to one department, must be approved
-- status: only relevant for department_admin accounts
-- ---------------------------------------------------
DROP TABLE IF EXISTS admins;
CREATE TABLE admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name     VARCHAR(150) NOT NULL,
    role          ENUM('super_admin','department_admin') NOT NULL DEFAULT 'super_admin',
    department_id INT DEFAULT NULL,
    status        ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved',
    phone_number  VARCHAR(20) DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default super admin login: username = admin / password = ChangeMe123!
-- (Change this after your first login — see README.)
INSERT INTO admins (username, password_hash, full_name, role, status) VALUES
('admin', '$2y$10$73CNs.JQDrEgeKqQx6JeveHGT3xQvJdAZTuS1NEeq2J2y54gmxuy.', 'Church Office Admin', 'super_admin', 'Approved');

-- ---------------------------------------------------
-- Departments (simple lookup for now — Phase 2 will
-- expand this with department-specific pages)
-- ---------------------------------------------------
DROP TABLE IF EXISTS departments;
CREATE TABLE departments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO departments (name, description) VALUES
('Welfare', 'Member welfare and outreach support'),
('Youth', 'Youth ministry'),
('Women', 'Women''s fellowship/ministry'),
('Men', 'Men''s fellowship/ministry'),
('The Wise', 'Senior/elderly ministry'),
('Children', 'Children''s ministry');

-- ---------------------------------------------------
-- Members
-- ---------------------------------------------------
DROP TABLE IF EXISTS members;
CREATE TABLE members (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    photo             VARCHAR(255)  DEFAULT NULL,
    full_name         VARCHAR(150)  NOT NULL,
    gender            ENUM('Male','Female') NOT NULL,
    date_of_birth     DATE          DEFAULT NULL,
    phone_number      VARCHAR(20)   NOT NULL,
    email             VARCHAR(150)  DEFAULT NULL,
    address           VARCHAR(255)  DEFAULT NULL,
    department_id     INT           DEFAULT NULL,
    membership_date   DATE          DEFAULT NULL,
    status            ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Contribution types (Tithe, Welfare, Special Offering,
-- plus any custom type the church wants to add)
-- ---------------------------------------------------
DROP TABLE IF EXISTS contribution_types;
CREATE TABLE contribution_types (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO contribution_types (name) VALUES
('Tithe'),
('Welfare Offering'),
('Special Offering'),
('Other Contribution');

-- ---------------------------------------------------
-- Contributions (individual payment records)
-- ---------------------------------------------------
DROP TABLE IF EXISTS contributions;
CREATE TABLE contributions (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    member_id           INT NOT NULL,
    contribution_type_id INT NOT NULL,
    amount              DECIMAL(10,2) NOT NULL,
    contribution_date   DATE NOT NULL,
    note                VARCHAR(255) DEFAULT NULL,
    recorded_by         INT DEFAULT NULL,
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (contribution_type_id) REFERENCES contribution_types(id),
    FOREIGN KEY (recorded_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Programs / events, and attendance records
-- Programs are church-wide (created by the church office).
-- Both super admins and department admins can mark attendance,
-- but department admins are scoped to their own members.
-- ---------------------------------------------------
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS programs;

CREATE TABLE programs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    event_date  DATE NOT NULL,
    created_by  INT DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE attendance (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    program_id  INT NOT NULL,
    member_id   INT NOT NULL,
    recorded_by INT DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_attendance (program_id, member_id),
    FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Site settings (logo, theme for the year, etc.)
-- Simple key/value store so more settings can be added later
-- without another schema change.
-- ---------------------------------------------------
DROP TABLE IF EXISTS site_settings;
CREATE TABLE site_settings (
    setting_key   VARCHAR(50) PRIMARY KEY,
    setting_value TEXT
) ENGINE=InnoDB;

INSERT INTO site_settings (setting_key, setting_value) VALUES
('logo_path', NULL),
('theme_for_year', NULL);

-- ---------------------------------------------------
-- General announcements shown on the public homepage
-- ---------------------------------------------------
DROP TABLE IF EXISTS announcements;
CREATE TABLE announcements (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(150) NOT NULL,
    body       TEXT NOT NULL,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;
