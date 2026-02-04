CREATE TABLE IF NOT EXISTS plant_growth_stages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100) NOT NULL,
    stage_name VARCHAR(50) NOT NULL,
    duration VARCHAR(50),
    description TEXT,
    image_url VARCHAR(255)
);

-- Insert 25 sample records
INSERT INTO plant_growth_stages (plant_name, stage_name, duration, description, image_url) VALUES
('Tomato','Seedling','0-3 weeks','Young plants developing roots and leaves','images/seedling.png'),
('Tomato','Vegetative','4-8 weeks','Rapid growth of stems and leaves','images/vegetative.png'),
('Tomato','Flowering','9-12 weeks','Formation of flowers and buds','images/flowering.png'),
('Tomato','Fruiting','13-16 weeks','Fruit development and maturation','images/fruiting.png'),
('Tomato','Harvest','17+ weeks','Ready for harvesting and yield collection','images/harvest.png'),

('Cucumber','Seedling','0-2 weeks','Germination and early leaf formation','images/seedling.png'),
('Cucumber','Vegetative','3-6 weeks','Strong vine and leaf growth','images/vegetative.png'),
('Cucumber','Flowering','7-9 weeks','Flower buds appear','images/flowering.png'),
('Cucumber','Fruiting','10-12 weeks','Cucumbers develop and grow','images/fruiting.png'),
('Cucumber','Harvest','13+ weeks','Harvest mature cucumbers','images/harvest.png'),

('Capsicum','Seedling','0-3 weeks','Roots and first leaves appear','images/seedling.png'),
('Capsicum','Vegetative','4-7 weeks','Stem and leaf growth','images/vegetative.png'),
('Capsicum','Flowering','8-10 weeks','Flowers start blooming','images/flowering.png'),
('Capsicum','Fruiting','11-14 weeks','Green fruits start forming','images/fruiting.png'),
('Capsicum','Harvest','15+ weeks','Harvest ripe fruits','images/harvest.png'),

('Carrot','Seedling','0-2 weeks','Seed germination','images/seedling.png'),
('Carrot','Vegetative','3-5 weeks','Leaf growth and root elongation','images/vegetative.png'),
('Carrot','Maturing','6-10 weeks','Root thickening','images/fruiting.png'),
('Carrot','Harvest','11+ weeks','Pull mature carrots','images/harvest.png'),

('Spinach','Seedling','0-1 week','Sprouting','images/seedling.png'),
('Spinach','Vegetative','2-3 weeks','Leaves grow rapidly','images/vegetative.png'),
('Spinach','Maturing','4-5 weeks','Leaves ready to harvest','images/fruiting.png'),
('Spinach','Harvest','6+ weeks','Harvest mature leaves','images/harvest.png'),

('Lettuce','Seedling','0-1 week','Germination','images/seedling.png'),
('Lettuce','Vegetative','2-3 weeks','Leaf growth','images/vegetative.png');
