-- Utilisateurs
INSERT INTO users (name, password, phone, created_at, role) VALUES
('Admin Principal', '{}', '0000000000', NOW(), 'ADMIN'),
('Jean Dupont', '{}', '0102030405', NOW(), 'AGENT'),
('Alice Client', '{}', '0203040506', NOW(), 'CUSTOMER');

-- Compagnies
INSERT INTO compagnies (name, agent_id, phone, email, address, longitude, latitude) VALUES
('Bénin Trans', 2, '0123456789', 'benin@trans.com', 'Cotonou, Akpakpa', 2.42, 6.37);

-- Véhicules
INSERT INTO materials (name, driver_name, driver_phone, plate, capacity, compagnie_id) VALUES
('Bus A', 'M. Alphonse', '97000123', 'BJ1234AB', 45, 1);

-- Voyages
INSERT INTO tracking (compagnie_id, material_id, country_departure, city_departure, country_arrival, city_arrival, day, start_time, end_time, status, amount, notes, date) VALUES
(1, 1, 'Bénin', 'Cotonou', 'Togo', 'Lomé', '2025-07-01', '08:30:00', '11:00:00', 'PENDING', 8500, 'Premier voyage test', NOW());

-- Réservations
INSERT INTO reservation (customer_id, tracking_id, additional_amount, payment_status, date, commentaire) VALUES
(3, 1, 1500, 'PAID', NOW(), 'Client VIP');
