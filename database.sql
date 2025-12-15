-- ===============================
-- Database: clinic_queue
-- ===============================

DROP DATABASE IF EXISTS clinic_queue;
CREATE DATABASE clinic_queue
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE clinic_queue;

-- ===============================
-- ROLES
-- ===============================
CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE
);

INSERT INTO roles(name) VALUES
('admin'),
('staff'),
('doctor');

-- ===============================
-- USERS (NO SEED USER HERE ❗)
-- ===============================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_roles (
  user_id INT NOT NULL,
  role_id INT NOT NULL,
  PRIMARY KEY(user_id, role_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- ===============================
-- PATIENTS
-- ===============================
CREATE TABLE patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(80) NOT NULL,
  last_name  VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  citizen_id VARCHAR(13) NOT NULL UNIQUE,
  hn VARCHAR(30) NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL
);

-- ===============================
-- ROOMS
-- ===============================
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_code VARCHAR(20) NOT NULL UNIQUE,
  room_name VARCHAR(100) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

INSERT INTO rooms(room_code, room_name) VALUES
('R1','ห้องตรวจ 1'),
('R2','ห้องตรวจ 2');

-- ===============================
-- QUEUES
-- ===============================
CREATE TABLE queues (
  id INT AUTO_INCREMENT PRIMARY KEY,
  queue_date DATE NOT NULL,
  queue_number INT NOT NULL,
  patient_id INT NOT NULL,
  room_id INT NOT NULL,
  status ENUM('waiting','calling','serving','done','skipped','cancelled')
         NOT NULL DEFAULT 'waiting',
  created_by INT NULL,
  cancel_reason VARCHAR(255) NULL,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  called_at DATETIME NULL,
  served_at DATETIME NULL,
  done_at DATETIME NULL,
  skipped_at DATETIME NULL,

  UNIQUE KEY uq_queue (queue_date, room_id, queue_number),
  KEY idx_queue_filter (queue_date, room_id, status),

  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (room_id) REFERENCES rooms(id),
  FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ===============================
-- QUEUE EVENTS (LOG STATUS CHANGE)
-- ===============================
CREATE TABLE queue_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  queue_id INT NOT NULL,
  action VARCHAR(50) NOT NULL,
  from_status VARCHAR(20) NULL,
  to_status VARCHAR(20) NULL,
  by_user_id INT NULL,
  note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (queue_id) REFERENCES queues(id) ON DELETE CASCADE,
  FOREIGN KEY (by_user_id) REFERENCES users(id)
);

-- ===============================
-- SMS
-- ===============================
CREATE TABLE sms_templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  content TEXT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

INSERT INTO sms_templates(code,name,content) VALUES
('QUEUE_CREATED','แจ้งออกบัตรคิว',
 'คลินิก: {clinic}
คุณ{fullname}
คิวของคุณคือ {qno}
ห้องตรวจ: {room}
วันที่ {date}'),
('QUEUE_CALLING','แจ้งถึงคิวแล้ว',
 'คลินิก: {clinic}
ถึงคิว {qno} แล้ว
กรุณาไปที่ {room}');

CREATE TABLE sms_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NULL,
  queue_id INT NULL,
  phone VARCHAR(20) NOT NULL,
  template_code VARCHAR(50) NULL,
  message TEXT NOT NULL,
  provider VARCHAR(30) NOT NULL DEFAULT 'thaibulks',
  provider_response TEXT NULL,
  status ENUM('success','failed','pending') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES patients(id),
  FOREIGN KEY (queue_id) REFERENCES queues(id),
  FOREIGN KEY (template_code) REFERENCES sms_templates(code)
);

-- ===============================
-- AUDIT LOGS
-- ===============================
CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(50) NULL,
  entity_id INT NULL,
  ip VARCHAR(45) NULL,
  user_agent VARCHAR(255) NULL,
  detail TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ===============================
-- SYSTEM SETTINGS
-- ===============================
CREATE TABLE system_settings (
  k VARCHAR(100) PRIMARY KEY,
  v TEXT NOT NULL
);

INSERT INTO system_settings(k,v) VALUES
('clinic_name','SRU Clinic'),
('sms_sender','SRUCLINIC'),
('sms_enabled','0'),
('sms_on_queue_created','1'),
('sms_on_calling','1'),
('thaibulks_api_url',''),
('thaibulks_api_key',''),
('thaibulks_api_secret','');
