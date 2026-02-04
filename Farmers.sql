CREATE TABLE `farmers` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `age` INT NOT NULL,
  `gender` VARCHAR(10),
  `phone` VARCHAR(20),
  `address` VARCHAR(255),
  `email` VARCHAR(100)
);
