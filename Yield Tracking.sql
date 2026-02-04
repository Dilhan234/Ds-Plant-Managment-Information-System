CREATE TABLE yield_tracking_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100) NOT NULL,
    crop_type VARCHAR(50),
    season VARCHAR(50),
    field_area DECIMAL(10,2), -- hectares
    yield_quantity DECIMAL(10,2), -- in kg or tons
    quality_grade VARCHAR(50),
    harvested_date DATE,
    losses DECIMAL(10,2), -- kg lost
    fertilizer_used TEXT,
    water_used TEXT,
    pest_disease_incidence TEXT,
    notes TEXT,
    report_image VARCHAR(255)
);
INSERT INTO yield_tracking_reports
(plant_name, crop_type, season, field_area, yield_quantity, quality_grade, harvested_date, losses, fertilizer_used, water_used, pest_disease_incidence, notes, report_image)
VALUES
('Tomato','Vegetable','Yala',2.5,500,'A','2025-06-10',20,'NPK 10:10:10 at 2 weeks, then 20:20:20','Irrigate 2x/week','Aphids: low','Harvested on schedule','images/yield/tomato1.png'),
('Tomato','Vegetable','Maha',3.0,600,'A','2025-01-15',25,'NPK 10:10:10 at 2 weeks, then 20:20:20','Irrigate 2x/week','Whiteflies: moderate','Good market quality','images/yield/tomato2.png'),
('Rice','Cereal','Yala',5.0,6500,'A','2025-07-05',100,'Urea 50kg/ha at tillering','Flooded field 5-10cm','Brown Planthopper: low','High yield','images/yield/rice1.png'),
('Rice','Cereal','Maha',6.0,7000,'A','2025-02-10',120,'Urea 50kg/ha at tillering','Flooded field 5-10cm','Stem borer: moderate','Good harvest','images/yield/rice2.png'),
('Maize','Cereal','Yala',3.5,4200,'B','2025-06-20',50,'NPK 15:15:15 at 3 weeks','Irrigate 2x/week','Stem borer: low','Slight losses due to pests','images/yield/maize1.png'),
('Maize','Cereal','Maha',4.0,4500,'B','2025-01-25',60,'NPK 15:15:15 at 3 weeks','Irrigate 2x/week','Fall armyworm: moderate','Good quality yield','images/yield/maize2.png'),
('Potato','Vegetable','Yala',1.5,1200,'A','2025-05-30',30,'NPK 10:20:20 at planting','Maintain soil moisture 70-80%','Late blight: low','Excellent tubers','images/yield/potato1.png'),
('Potato','Vegetable','Maha',1.8,1300,'A','2025-12-05',35,'NPK 10:20:20 at planting','Maintain soil moisture 70-80%','Late blight: low','High-quality tubers','images/yield/potato2.png'),
('Banana','Fruit','All Year',2.0,3500,'A','2025-12-15',0,'Split NPK doses','Irrigate 3x/week','Banana weevil: none','Healthy harvest','images/yield/banana1.png'),
('Banana','Fruit','Yala',2.2,3600,'A','2025-06-25',0,'Split NPK doses','Irrigate 3x/week','Banana weevil: none','Excellent yield','images/yield/banana2.png'),
('Mango','Fruit','Maha',4.0,2500,'B','2025-05-10',100,'NPK 10:10:10 at flowering','Irrigate weekly','Mango hopper: moderate','Some fruits lost to pests','images/yield/mango1.png'),
('Mango','Fruit','Yala',4.5,2600,'B','2025-07-15',90,'NPK 10:10:10 at flowering','Irrigate weekly','Mango hopper: moderate','Good marketable fruits','images/yield/mango2.png'),
('Chili','Vegetable','Yala',1.2,300,'A','2025-06-01',5,'Fertilize 20:10:10 at planting','Irrigate 2x/week','Thrips: low','High-quality harvest','images/yield/chili1.png'),
('Chili','Vegetable','Maha',1.5,320,'A','2025-01-20',6,'Fertilize 20:10:10 at planting','Irrigate 2x/week','Thrips: low','Excellent harvest','images/yield/chili2.png'),
('Papaya','Fruit','All Year',2.5,2000,'A','2025-08-15',50,'NPK 15:15:15 monthly','Irrigate 2x/week','Mealybug: low','Excellent fruit quality','images/yield/papaya1.png'),
('Papaya','Fruit','Yala',2.8,2100,'A','2025-06-20',45,'NPK 15:15:15 monthly','Irrigate 2x/week','Mealybug: low','High-quality harvest','images/yield/papaya2.png'),
('Cucumber','Vegetable','Yala',1.0,150,'B','2025-06-20',10,'Fertilize 10:10:10 weekly','Irrigate daily','Downy mildew: low','Slight quality reduction','images/yield/cucumber1.png'),
('Cucumber','Vegetable','Maha',1.2,160,'B','2025-01-25',12,'Fertilize 10:10:10 weekly','Irrigate daily','Downy mildew: low','Good quality','images/yield/cucumber2.png'),
('Onion','Vegetable','Maha',2.0,800,'A','2025-02-05',15,'20:10:10 at 3 weeks','Irrigate 2x/week','Thrips: low','Good bulb quality','images/yield/onion1.png'),
('Onion','Vegetable','Yala',2.2,850,'A','2025-06-10',18,'20:10:10 at 3 weeks','Irrigate 2x/week','Thrips: low','Excellent bulbs','images/yield/onion2.png'),
('Strawberry','Fruit','Yala',0.5,100,'A','2025-06-05',2,'NPK 10:10:10 weekly','Irrigate 3x/week','Gray mold: low','Sweet berries','images/yield/strawberry1.png'),
('Strawberry','Fruit','Maha',0.6,120,'A','2025-01-10',3,'NPK 10:10:10 weekly','Irrigate 3x/week','Gray mold: low','Excellent quality','images/yield/strawberry2.png'),
('Sweet Potato','Vegetable','Yala',1.8,900,'B','2025-06-15',20,'NPK 10:10:10 at planting','Irrigate 2x/week','Root rot: low','Good harvest','images/yield/sweetpotato1.png'),
('Sweet Potato','Vegetable','Maha',2.0,950,'B','2025-01-20',18,'NPK 10:10:10 at planting','Irrigate 2x/week','Root rot: low','Healthy tubers','images/yield/sweetpotato2.png'),
('Carrot','Vegetable','Yala',1.0,400,'A','2025-06-18',5,'NPK 10:20:10 at planting','Irrigate 2x/week','Aphids: low','Sweet and straight roots','images/yield/carrot1.png'),
('Carrot','Vegetable','Maha',1.2,420,'A','2025-01-22',6,'NPK 10:20:10 at planting','Irrigate 2x/week','Aphids: low','High-quality roots','images/yield/carrot2.png'),
('Spinach','Vegetable','Yala',0.8,200,'A','2025-06-12',3,'Fertilize 10:10:10 weekly','Irrigate daily','Leaf miner: low','Fresh leaves','images/yield/spinach1.png'),
('Spinach','Vegetable','Maha',1.0,220,'A','2025-01-18',4,'Fertilize 10:10:10 weekly','Irrigate daily','Leaf miner: low','Excellent quality leaves','images/yield/spinach2.png');
