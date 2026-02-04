CREATE TABLE `settings` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `system_name` VARCHAR(100),
  `admin_email` VARCHAR(100),
  `notification_email` VARCHAR(100),
  `timezone` VARCHAR(100)
);
