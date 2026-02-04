CREATE TABLE IF NOT EXISTS `plants` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `plant_name` VARCHAR(100) NOT NULL,
  `plant_type` VARCHAR(50),
  `variety` VARCHAR(50),
  `season` VARCHAR(50),
  `description` VARCHAR(255)
);

-- Sample data (10 entries)
INSERT INTO `plants` (plant_name, plant_type, variety, season, description) VALUES
('Rice', 'Cereal', 'Samba', 'Maha', 'High yield rice variety'),
('Tomato', 'Vegetable', 'Roma', 'Yala', 'Organic tomato variety'),
('Maize', 'Cereal', 'White Maize', 'Maha', 'Drought-resistant maize'),
('Potato', 'Vegetable', 'Irish', 'Yala', 'High quality potato'),
('Chili', 'Vegetable', 'Bird Eye', 'Maha', 'Spicy chili for export'),
('Mango', 'Fruit', 'Alphonso', 'Yala', 'Sweet and juicy mango'),
('Banana', 'Fruit', 'Red Banana', 'Maha', 'Rich in nutrients'),
('Coconut', 'Tree', 'Tall', 'Maha', 'Coconut for oil and milk'),
('Papaya', 'Fruit', 'Solo', 'Yala', 'Fast-growing papaya variety'),
('Sugarcane', 'Cereal', 'High Sugar', 'Maha', 'Used for sugar production');
