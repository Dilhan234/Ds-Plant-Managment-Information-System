CREATE TABLE IF NOT EXISTS `fields` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `field_code` VARCHAR(50) NOT NULL,
  `field_name` VARCHAR(100) NOT NULL,
  `farmer_name` VARCHAR(100),
  `location` VARCHAR(100) NOT NULL,
  `size` DECIMAL(6,2),
  `soil_type` VARCHAR(50),
  `crop_type` VARCHAR(50),
  `irrigation_type` VARCHAR(50),
  `status` VARCHAR(50) DEFAULT 'Active',
  `notes` VARCHAR(255),
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert 10 sample fields
INSERT INTO `fields` (field_code, field_name, farmer_name, location, size, soil_type, crop_type, irrigation_type, status, notes) VALUES
('F001','Field A','John Perera','Colombo',2.5,'Clay','Rice','Sprinkler','Active','Near river'),
('F002','Field B','Samanthi Silva','Kandy',3.0,'Sandy','Vegetables','Drip','Active','Organic farm'),
('F003','Field C','Ruwan Fernando','Galle',1.8,'Loamy','Tea','Flood','Active','Hilly terrain'),
('F004','Field D','Nadeesha Perera','Matara',2.2,'Clay','Coconut','Drip','Active','Coastal area'),
('F005','Field E','Chathura Silva','Anuradhapura',3.5,'Silty','Maize','Sprinkler','Active','Irrigated field'),
('F006','Field F','Sanduni Jayasekara','Polonnaruwa',2.0,'Loamy','Rice','Flood','Active','Near reservoir'),
('F007','Field G','Kasun Perera','Kurunegala',4.0,'Sandy','Vegetables','Drip','Active','High yield land'),
('F008','Field H','Himasha Silva','Badulla',2.8,'Clay','Tea','Flood','Active','Mountain slope'),
('F009','Field I','Dinesh Fernando','Ratnapura',3.2,'Loamy','Rubber','Sprinkler','Active','Plantation area'),
('F010','Field J','Thilini Perera','Kegalle',1.5,'Silty','Rice','Flood','Active','Small field near river');
