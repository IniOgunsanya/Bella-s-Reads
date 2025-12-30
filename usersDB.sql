CREATE DATABASE users if not exists;
USE users;

CREATE TABLE users(
fName VARCHAR(255) NOT NULL,
lName VARCHAR(255) NOT NULL,
username VARCHAR(255) NOT NULL,
email VARCHAR(255) NOT NULL,
password VARCHAR(255) NOT NULL
);

INSERT INTO users(fName, lName, username, email, password) VALUES
('Ibrahim', 'P', 'ibP', 'ibp@gmai.com', 'Macosasa123!');
INSERT INTO users(fName, lName, username, email, password) VALUES
('Jake', 'H', 'jaH', 'jaH@gmai.com', 'Macosasa1!');