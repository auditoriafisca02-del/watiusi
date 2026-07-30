-- Schema for WatiUsi

-- Usuarios
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(255),
  role ENUM('admin','user') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contactos
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  phone VARCHAR(32) NOT NULL,
  name VARCHAR(255),
  opt_in TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(phone)
);

-- Plantillas
CREATE TABLE IF NOT EXISTS templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  language VARCHAR(10) NOT NULL,
  body TEXT,
  components JSON NULL,
  approved TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Campañas
CREATE TABLE IF NOT EXISTS campaigns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  user_id INT,
  template_id INT,
  status ENUM('draft','scheduled','running','finished') DEFAULT 'draft',
  scheduled_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Recipientes por campaña
CREATE TABLE IF NOT EXISTS campaign_recipients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  campaign_id INT NOT NULL,
  contact_id INT NOT NULL,
  status ENUM('pending','sent','failed') DEFAULT 'pending',
  last_error TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cola de mensajes
CREATE TABLE IF NOT EXISTS message_queue (
  id INT AUTO_INCREMENT PRIMARY KEY,
  to_phone VARCHAR(32) NOT NULL,
  template_id INT,
  components JSON NULL,
  campaign_id INT NULL,
  status ENUM('queued','processing','sent','failed') DEFAULT 'queued',
  attempts TINYINT UNSIGNED DEFAULT 0,
  last_attempt_at DATETIME NULL,
  error TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Mensajes entrantes/salientes
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  direction ENUM('in','out') NOT NULL,
  phone VARCHAR(32) NOT NULL,
  body TEXT,
  meta JSON NULL,
  campaign_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
