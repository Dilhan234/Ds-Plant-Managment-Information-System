CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(100),
    field_name VARCHAR(100),
    farmer_name VARCHAR(100),
    season VARCHAR(50),
    yield_amount VARCHAR(50),
    report_date DATE
);
