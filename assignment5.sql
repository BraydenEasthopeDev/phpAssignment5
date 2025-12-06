-- ---------------------------------------------------------
-- Database: assignment5
-- ---------------------------------------------------------

CREATE DATABASE IF NOT EXISTS assignment5;
USE assignment5;

-- ---------------------------------------------------------
-- Table: authentication
-- Stores all registered users, their hashed password, and
-- their selected background image.
-- ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS authentication (
    userID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,   -- Unique user ID
    user VARCHAR(50) NOT NULL UNIQUE,                 -- Username (must be unique)
    pass VARCHAR(255) NOT NULL,                       -- Hashed password
    backgroundImage SMALLINT NOT NULL DEFAULT 1       -- Selected background ID (1–3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- (Optional) Insert some sample users for testing
-- Passwords here are example hashes for 'password123'
-- ---------------------------------------------------------
/*
INSERT INTO authentication (user, pass, backgroundImage)
VALUES
('brady', '$2y$10$abcdefghijklmnopqrstuvhashhere', 1),
('testuser', '$2y$10$abcdefghijklmnopqrstuvhashhere', 2);
*/
