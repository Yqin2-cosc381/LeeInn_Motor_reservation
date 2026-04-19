DROP DATABASE IF EXISTS LeeInnDB;
CREATE DATABASE LeeInnDB;
USE LeeInnDB;

CREATE TABLE Rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) NOT NULL,
    room_type VARCHAR(50),
    price_per_night DECIMAL(10, 2)
);

CREATE TABLE Customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    address VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(50) NOT NULL
);

CREATE TABLE Reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    room_id INT,
    check_in DATE,
    check_out DATE,
    FOREIGN KEY (customer_id) REFERENCES Customers(customer_id),
    FOREIGN KEY (room_id) REFERENCES Rooms(room_id)
);

INSERT INTO Rooms (room_number, room_type, price_per_night) VALUES 
('105', ' ', 80.00), ('107', 'QQ', 120.00), ('111', 'K', 250.00), ('113', 'QQ', 85.00), ('115', 'K', 180.00),
('117', 'K', 80.00), ('119', 'QQ', 120.00), ('121', 'QQ', 250.00), ('123', 'QQ', 85.00), ('125', 'Q', 180.00),
('112', 'K', 80.00), ('114', 'K', 120.00), ('116', 'Q', 250.00), ('118', 'K', 85.00), ('120', 'K', 180.00),
('122', 'Q', 80.00), ('124', 'Q', 120.00), ('201', 'Q', 250.00), ('203', 'QQ', 85.00), ('205', 'QQ', 180.00),
('207', 'QQ', 80.00), ('209', 'QQ', 120.00), ('211', 'QQ', 250.00), ('213', 'QQ', 85.00), ('215', 'QQ', 180.00),
('217', 'QQ', 80.00), ('219', 'QQ', 120.00), ('221', 'QQ', 250.00), ('223', 'QQ', 85.00), ('225', 'Q', 180.00),
('202', 'QQ', 80.00), ('204', 'K', 120.00), ('206', 'K', 250.00), ('208', 'K', 85.00), ('210', 'K', 180.00),
('212', 'K', 80.00), ('214', 'K', 120.00), ('216', 'K', 250.00), ('218', 'K', 85.00), ('220', 'K', 180.00),
('222', 'Q', 80.00), ('224', 'Q', 120.00);

INSERT INTO Customers (first_name, last_name, `address`, city,`state`) VALUES 
('John', 'Lee', '2890 2th street', 'Ann Arbor', 'MI'), ('Jane', 'Smith', '2789 3th street', 'Ann Arbor', 'MI'), ('Alice', 'Brown', '2900 4th street', 'Ann Arbor', 'MI'), ('Bob', 'Davis', '2769 4th street', 'Ann Arbor', 'MI'), ('Charlie', 'Wilson', '1789 5th street', 'Ann Arbor', 'MI');

INSERT INTO Reservations (customer_id, room_id, check_in, check_out) VALUES 
(1, 1, '2026-04-18','2026-04-20'), (2, 2, '2026-04-18','2026-04-19'), (3, 3, '2026-04-19','2026-04-21'), (4, 4, '2026-04-20','2026-04-22'), (5, 5, '2026-04-21','2026-04-25');
