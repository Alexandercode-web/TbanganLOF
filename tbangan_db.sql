-- CREATE DATABASE IF NOT EXIST tbangan_db;
-- USE tbangan_db;

-- ================================
-- TABLE: USERS
-- ================================
CREATE TABLE users (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(255) NOT NULL,
    lastName VARCHAR(255),
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(50),
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- TABLE: CATEGORIES
-- ================================
CREATE TABLE categories (
    categoryID INT AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(255) NOT NULL
);

-- ================================
-- TABLE: LOCATIONS
-- ================================
CREATE TABLE locations (
    locationID INT AUTO_INCREMENT PRIMARY KEY,
    locationName VARCHAR(255) NOT NULL,
    -- descriptionName VARCHAR(255)
);

-- ================================
-- TABLE: ITEMS
-- ================================
CREATE TABLE items (
    itemID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status VARCHAR(50),
    dateReported DATETIME DEFAULT CURRENT_TIMESTAMP,
    dateLostOrFound DATETIME,

    reportedBy INT NULL,
    categoryId INT NULL,
    locationId INT NULL,

    CONSTRAINT fk_items_user FOREIGN KEY (reportedBy)
        REFERENCES users(userID),

    CONSTRAINT fk_items_category FOREIGN KEY (categoryId)
        REFERENCES categories(categoryID),

    CONSTRAINT fk_items_location FOREIGN KEY (locationId)
        REFERENCES locations(locationID)
);


