
CREATE DATABASE bus_voyages;
USE bus_voyages;

--  Table : utilisateurs
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  role ENUM('ADMIN', 'CUSTOMERS', 'AGENT') NOT NULL
);

--  Table : compagnies
CREATE TABLE compagnies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  agent_id INT,
  phone VARCHAR(20),
  email VARCHAR(100),
  address TEXT,
  longitude DECIMAL(10,8),
  latitude DECIMAL(10,8),
  FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
);

--  Table : véhicules (materials)
CREATE TABLE materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  driver_name VARCHAR(100),
  driver_phone VARCHAR(20),
  plate VARCHAR(20),
  compagnie_id INT,
  capacity INT,
  FOREIGN KEY (compagnie_id) REFERENCES compagnies(id) ON DELETE CASCADE
);

--  Table : trajets (tracking)
CREATE TABLE tracking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  compagnie_id INT,
  countries_departure VARCHAR(100),
  day VARCHAR(50),
  start_time TIME,
  end_time TIME DEFAULT NULL,
  country_arrival VARCHAR(100),
  city_departure VARCHAR(100),
  city_arrival VARCHAR(100),
  status ENUM('In_progress', 'Pending', 'Cancel', 'Completed') DEFAULT 'Pending',
  date DATE,
  materials_id INT,
  amount DECIMAL(10,2),
  note TEXT,
  FOREIGN KEY (compagnie_id) REFERENCES compagnies(id) ON DELETE CASCADE,
  FOREIGN KEY (materials_id) REFERENCES materials(id) ON DELETE SET NULL
);

--  Table : réservations
CREATE TABLE reservation (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT,
  tracking_id INT,
  additional_amount DECIMAL(10,2),
  payment_status ENUM('PAID', 'UNPAID') DEFAULT 'UNPAID',
  date DATE,
  commentaires TEXT,
  FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (tracking_id) REFERENCES tracking(id) ON DELETE CASCADE
);
