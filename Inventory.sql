CREATE TABLE IF NOT EXISTS `inventory` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `item_name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50),
  `supplier` VARCHAR(100),
  `quantity` INT NOT NULL DEFAULT 0,
  `unit` VARCHAR(20),
  `unit_price` DECIMAL(10,2) DEFAULT 0.00,
  `purchase_date` DATE,
  `expiry_date` DATE,
  `description` VARCHAR(255)
);
INSERT INTO `inventory` (item_name, category, supplier, quantity, unit, unit_price, purchase_date, expiry_date, description)
VALUES
('Urea Fertilizer', 'Fertilizer', 'ABC Suppliers', 100, 'kg', 1200.00, '2026-02-01', '2027-02-01', 'High quality urea fertilizer'),
('Potash Fertilizer', 'Fertilizer', 'XYZ Suppliers', 50, 'kg', 1500.00, '2026-01-15', '2027-01-15', 'Potash for soil enrichment'),
('Tomato Seeds', 'Seeds', 'SeedCo', 200, 'pack', 500.00, '2026-01-20', '2026-12-31', 'Hybrid tomato seeds'),
('Corn Seeds', 'Seeds', 'AgriSeeds', 150, 'pack', 400.00, '2026-01-25', '2026-12-31', 'High yield corn seeds'),
('Tractor Fuel', 'Fuel', 'PetroSL', 500, 'litre', 250.00, '2026-01-10', '2026-12-31', 'Diesel for tractors'),
('Insecticide', 'Pesticide', 'PestControl', 80, 'litre', 800.00, '2026-01-05', '2027-01-05', 'General crop insecticide'),
('Hand Gloves', 'Tools', 'SafetyGear', 300, 'pair', 150.00, '2026-01-08', '2028-01-08', 'Protective gloves for farm work'),
('Water Pump', 'Equipment', 'AgriEquip', 10, 'unit', 25000.00, '2026-01-12', '2030-01-12', 'Electric water pump for irrigation'),
('Sprayer', 'Equipment', 'FarmTools', 15, 'unit', 12000.00, '2026-01-15', '2030-01-15', 'Hand operated pesticide sprayer'),
('Organic Compost', 'Fertilizer', 'GreenFarm', 100, 'kg', 700.00, '2026-01-18', '2027-01-18', 'Organic compost for soil enrichment');
