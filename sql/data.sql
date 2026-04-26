CREATE TABLE technicians (
    technician_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR (50),
    first_name VARCHAR (50),
    last_name VARCHAR (50),
    date_of_birth VARCHAR (50),
    specialization TEXT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE repair_jobs (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    device_name VARCHAR (50),
    status VARCHAR (255),
    issue_description TEXT,
    cost DECIMAL(10, 2),
    technician_id INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_completed TIMESTAMP NULL
);

INSERT INTO technicians (username, first_name, last_name, date_of_birth, specialization) VALUES
('jdelacruz', 'Juan', 'Dela Cruz', '2000-05-17', 'Laptop Motherboard Repair'),
('msoriano', 'Maria', 'Soriano', '2002-08-22', 'Smartphone Screen Replacement'),
('rreyes', 'Ramon', 'Reyes', '1991-11-30', 'Household Appliance Troubleshooting');

INSERT INTO repair_jobs (device_name, status, issue_description, technician_id, cost) VALUES
('Acer Nitro 5', 'Pending', 'No power and dead boot', 1, 5000.00),
('iPhone 17 Pro', 'In Progress', 'Cracked OLED screen', 2, 30000.00),
('Samsung Refrigerator', 'Completed', 'Not cooling properly inside', 3, 15000.00),
('Asus ROG Strix Laptop', 'Pending', 'Keyboard keys are sticky and not responding', 1, 8000.00);