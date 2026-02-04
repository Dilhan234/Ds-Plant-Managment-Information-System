CREATE TABLE fertilizer_water_management (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(100) NOT NULL,
    fertilizer_type VARCHAR(100),
    fertilizer_quantity VARCHAR(100),
    application_method VARCHAR(100),
    application_frequency VARCHAR(100),
    water_requirement VARCHAR(100),
    irrigation_method VARCHAR(100),
    irrigation_frequency VARCHAR(100),
    soil_moisture VARCHAR(100),
    growth_stage VARCHAR(100),
    description TEXT
);
INSERT INTO fertilizer_water_management
(plant_name, fertilizer_type, fertilizer_quantity, application_method, application_frequency,
 water_requirement, irrigation_method, irrigation_frequency, soil_moisture, growth_stage, description)
VALUES

('Tomato','NPK 15-15-15','50 kg/ha','Soil application','Every 14 days',
 'Medium','Drip Irrigation','Every 2 days','Moderate','Vegetative',
 'Balanced fertilizer promotes leaf and stem growth; drip irrigation maintains consistent moisture.'),

('Tomato','Potassium Sulphate','30 kg/ha','Side dressing','Flowering stage',
 'Medium','Drip Irrigation','Daily','Moderate','Flowering',
 'Potassium improves flowering and fruit setting; avoid water stress.'),

('Rice','Urea','60 kg/ha','Broadcasting','3 split applications',
 'High','Flood Irrigation','Continuous','High','Tillering',
 'Nitrogen enhances tiller formation; standing water is essential.'),

('Rice','DAP','40 kg/ha','Basal application','Once',
 'High','Flood Irrigation','Continuous','High','Seedling',
 'Phosphorus supports early root development in paddy fields.'),

('Maize','NPK 10-20-20','45 kg/ha','Row placement','Every 21 days',
 'Medium','Furrow Irrigation','Every 5 days','Moderate','Vegetative',
 'Supports rapid vegetative growth and root expansion.'),

('Potato','NPK 12-12-17','55 kg/ha','Soil incorporation','Every 20 days',
 'Medium','Sprinkler','Every 3 days','Moist','Tuber formation',
 'Adequate potassium ensures good tuber size and quality.'),

('Chili','Urea','40 kg/ha','Side dressing','Every 15 days',
 'Medium','Drip Irrigation','Every 2 days','Moderate','Flowering',
 'Nitrogen boosts vegetative growth; avoid overwatering.'),

('Onion','DAP','35 kg/ha','Basal application','Once',
 'Low','Drip Irrigation','Every 4 days','Low','Bulb formation',
 'Phosphorus promotes strong bulb development.'),

('Cabbage','NPK 20-10-10','60 kg/ha','Soil application','Every 14 days',
 'Medium','Sprinkler','Every 2 days','Moist','Head formation',
 'High nitrogen improves leafy head growth.'),

('Carrot','Organic Compost','5 tons/ha','Soil mixing','Once',
 'Low','Sprinkler','Every 4 days','Moderate','Root development',
 'Organic matter improves soil structure and root quality.'),

('Brinjal','NPK 15-15-15','50 kg/ha','Soil application','Every 20 days',
 'Medium','Drip Irrigation','Every 3 days','Moderate','Vegetative',
 'Balanced nutrients support steady plant growth.'),

('Banana','Urea','100 kg/ha','Ring application','Monthly',
 'High','Drip Irrigation','Daily','High','Vegetative',
 'High nitrogen supports rapid leaf growth.'),

('Banana','MOP','80 kg/ha','Soil application','Flowering stage',
 'High','Drip Irrigation','Daily','High','Fruiting',
 'Potassium improves fruit size and sweetness.'),

('Mango','Organic Manure','10 kg/tree','Soil application','Yearly',
 'Medium','Basin Irrigation','Weekly','Moderate','Vegetative',
 'Improves soil fertility and microbial activity.'),

('Papaya','NPK 14-14-14','60 kg/ha','Soil application','Monthly',
 'Medium','Drip Irrigation','Every 2 days','Moderate','Vegetative',
 'Supports continuous growth and fruiting.'),

('Groundnut','Gypsum','25 kg/ha','Soil application','Flowering',
 'Low','Rainfed','As required','Low','Pegging',
 'Calcium improves pod filling.'),

('Sugarcane','Urea','120 kg/ha','Side dressing','Every 30 days',
 'High','Furrow Irrigation','Every 7 days','High','Tillering',
 'Nitrogen enhances cane elongation.'),

('Tea','NPK 20-10-10','70 kg/ha','Broadcasting','Every 2 months',
 'High','Sprinkler','Weekly','High','Plucking stage',
 'Ensures continuous leaf production.'),

('Coffee','Organic Compost','8 kg/plant','Soil application','Yearly',
 'Medium','Basin Irrigation','Weekly','Moderate','Vegetative',
 'Improves soil organic carbon and moisture retention.'),

('Pepper','NPK 12-12-17','45 kg/ha','Soil application','Every 20 days',
 'Medium','Drip Irrigation','Every 3 days','Moderate','Flowering',
 'Potassium supports flower retention.'),

('Lettuce','Liquid Fertilizer','10 L/ha','Foliar spray','Weekly',
 'Low','Sprinkler','Every 2 days','Moist','Leaf growth',
 'Fast-acting nutrients for leafy vegetables.'),

('Cucumber','NPK 15-15-15','50 kg/ha','Soil application','Every 15 days',
 'High','Drip Irrigation','Daily','High','Flowering',
 'Consistent water supply ensures uniform fruits.'),

('Pumpkin','Organic Compost','6 tons/ha','Soil incorporation','Once',
 'Medium','Furrow Irrigation','Every 4 days','Moderate','Vine growth',
 'Organic matter improves soil aeration.'),

('Okra','Urea','35 kg/ha','Side dressing','Every 20 days',
 'Medium','Drip Irrigation','Every 3 days','Moderate','Vegetative',
 'Promotes rapid stem growth.'),

('Beans','DAP','30 kg/ha','Basal application','Once',
 'Low','Rainfed','As required','Low','Flowering',
 'Phosphorus supports pod formation.'),

('Peanut','Gypsum','20 kg/ha','Soil application','Flowering',
 'Low','Rainfed','As required','Low','Pegging',
 'Improves kernel filling.'),

('Spinach','Urea','25 kg/ha','Broadcasting','Everyseeds stage',
 'Low','Sprinkler','Every 2 days','Moist','Leaf growth',
 'Light nitrogen dose supports tender leaves.'),

('Mustard','NPK 10-20-20','40 kg/ha','Soil application','Once',
 'Low','Rainfed','As required','Low','Flowering',
 'Balanced nutrients improve oil content.'),

('Sunflower','Urea','45 kg/ha','Side dressing','Vegetative',
 'Medium','Furrow Irrigation','Every 6 days','Moderate','Vegetative',
 'Nitrogen improves head size.'),

('Wheat','DAP','50 kg/ha','Basal application','Once',
 'Medium','Furrow Irrigation','Every 10 days','Moderate','Tillering',
 'Phosphorus improves root strength and yield.');
