CREATE DATABASE IF NOT EXISTS ss;
USE ss;

-- Table: app
CREATE TABLE IF NOT EXISTS app (
    name VARCHAR(255),
    dob VARCHAR(50),
    father_name VARCHAR(255),
    mother_name VARCHAR(255),
    gender VARCHAR(50),
    address VARCHAR(500),
    contact_no VARCHAR(20),
    area VARCHAR(100),
    ward_no VARCHAR(50),
    RATION_CARD_ID VARCHAR(50) PRIMARY KEY,
    status VARCHAR(50),
    DATE DATE,
    image VARCHAR(255),
    -- Added columns below to prevent errors from update1.php which uses different names
    fatherName VARCHAR(255),
    motherName VARCHAR(255),
    contactNo VARCHAR(20),
    wardNo VARCHAR(50),
    id VARCHAR(50)
);

-- Table: dependency
CREATE TABLE IF NOT EXISTS dependency (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255),
    Ration_Card_ID VARCHAR(50),
    Depenency_Name VARCHAR(255),
    Relationship VARCHAR(100),
    Gender VARCHAR(50),
    Date_of_Birth VARCHAR(50),
    Age VARCHAR(10),
    image VARCHAR(255)
);

-- save.php uses a different database named 'ration', so we create it here as well.
CREATE DATABASE IF NOT EXISTS ration;
USE ration;

CREATE TABLE IF NOT EXISTS ration (
    name VARCHAR(255),
    dob VARCHAR(50),
    father_name VARCHAR(255),
    mother_name VARCHAR(255),
    gender VARCHAR(50),
    address VARCHAR(500),
    contact_no VARCHAR(20),
    area VARCHAR(100),
    ward_no VARCHAR(50),
    id VARCHAR(50) PRIMARY KEY
);
