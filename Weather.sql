
CREATE TABLE IF NOT EXISTS `weather` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `date` DATE NOT NULL,
  `location` VARCHAR(100) NOT NULL,
  `temperature` DECIMAL(5,2),
  `humidity` DECIMAL(5,2),
  `rainfall` DECIMAL(5,2),
  `condition` VARCHAR(50),
  `time_of_day` VARCHAR(50),
  `notes` VARCHAR(255)
);

-- Sample data for 25 districts of Sri Lanka
INSERT INTO `weather` (`date`, `location`, `temperature`, `humidity`, `rainfall`, `condition`, `time_of_day`, `notes`) VALUES
('2026-02-01', 'Colombo', 32.5, 78, 10, 'Rainy', 'Morning', 'Light rain'),
('2026-02-01', 'Gampaha', 31.0, 75, 8, 'Cloudy', 'Afternoon', 'Cloudy with light showers'),
('2026-02-01', 'Kalutara', 32.0, 80, 12, 'Rainy', 'Morning', 'Thundery showers'),
('2026-02-01', 'Kandy', 28.0, 65, 0, 'Sunny', 'Afternoon', 'Hot and sunny'),
('2026-02-01', 'Matale', 29.0, 70, 2, 'Partly Cloudy', 'Evening', 'Mild cloud cover'),
('2026-02-01', 'Nuwara Eliya', 18.0, 90, 5, 'Foggy', 'Morning', 'Low clouds and fog'),
('2026-02-01', 'Galle', 30.0, 70, 5, 'Cloudy', 'Evening', 'Partly cloudy'),
('2026-02-01', 'Matara', 31.0, 72, 7, 'Rainy', 'Morning', 'Showers expected'),
('2026-02-01', 'Hambantota', 33.0, 65, 0, 'Sunny', 'Afternoon', 'Clear skies'),
('2026-02-01', 'Jaffna', 33.5, 60, 0, 'Sunny', 'Afternoon', 'Hot and dry'),
('2026-02-01', 'Kilinochchi', 34.0, 62, 0, 'Sunny', 'Afternoon', 'Hot and dry'),
('2026-02-01', 'Mannar', 32.5, 63, 0, 'Sunny', 'Afternoon', 'Clear weather'),
('2026-02-01', 'Vavuniya', 33.0, 64, 0, 'Sunny', 'Afternoon', 'Dry weather'),
('2026-02-01', 'Mullaitivu', 32.0, 66, 0, 'Sunny', 'Afternoon', 'Clear skies'),
('2026-02-01', 'Trincomalee', 33.0, 68, 3, 'Partly Cloudy', 'Morning', 'Some clouds'),
('2026-02-01', 'Batticaloa', 32.5, 70, 4, 'Cloudy', 'Morning', 'Overcast conditions'),
('2026-02-01', 'Ampara', 33.0, 68, 5, 'Rainy', 'Afternoon', 'Showers likely'),
('2026-02-01', 'Anuradhapura', 34.0, 60, 0, 'Sunny', 'Afternoon', 'Hot and dry'),
('2026-02-01', 'Polonnaruwa', 33.5, 62, 0, 'Sunny', 'Afternoon', 'Clear skies'),
('2026-02-01', 'Kurunegala', 32.0, 70, 6, 'Rainy', 'Morning', 'Light showers'),
('2026-02-01', 'Puttalam', 33.0, 65, 0, 'Sunny', 'Afternoon', 'Clear weather'),
('2026-02-01', 'Kegalle', 31.0, 72, 8, 'Rainy', 'Morning', 'Scattered showers'),
('2026-02-01', 'Ratnapura', 30.0, 75, 10, 'Rainy', 'Morning', 'Heavy rain expected'),
('2026-02-01', 'Badulla', 28.0, 68, 3, 'Partly Cloudy', 'Evening', 'Clouds with sun'),
('2026-02-01', 'Monaragala', 32.0, 66, 2, 'Sunny', 'Afternoon', 'Hot weather'),
('2026-02-01', 'Nuwara Eliya', 18.5, 88, 6, 'Foggy', 'Morning', 'Cold and misty');
