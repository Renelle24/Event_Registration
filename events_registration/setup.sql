-- ============================================================
-- EVENTS REGISTRATION SYSTEM - DATABASE SETUP
-- Run this file in phpMyAdmin or MySQL CLI before using the app
-- ============================================================

CREATE DATABASE IF NOT EXISTS Registration;
USE Registration;

-- ============================================================
-- TABLE: Events
-- ============================================================
CREATE TABLE IF NOT EXISTS Events (
    evCode    INT PRIMARY KEY AUTO_INCREMENT,
    evName    TEXT NOT NULL,
    evDate    DATE NOT NULL,
    evVenue   TEXT NOT NULL,
    evRFee    DECIMAL(10,2) NOT NULL
);

-- ============================================================
-- TABLE: Participants
-- ============================================================
CREATE TABLE IF NOT EXISTS Participants (
    partID    INT PRIMARY KEY AUTO_INCREMENT,
    evCode    INT NOT NULL,
    partFName TEXT NOT NULL,
    partLName TEXT NOT NULL,
    partDRate DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (evCode) REFERENCES Events(evCode) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- TABLE: Registration
-- ============================================================
CREATE TABLE IF NOT EXISTS Registration (
    regCode   INT PRIMARY KEY AUTO_INCREMENT,
    partID    INT NOT NULL,
    regDate   DATE NOT NULL,
    regFPaid  DECIMAL(10,2) NOT NULL,
    regPMode  TEXT NOT NULL,
    FOREIGN KEY (partID) REFERENCES Participants(partID) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- SAMPLE DATA (optional - delete if not needed)
-- ============================================================
INSERT INTO Events (evName, evDate, evVenue, evRFee) VALUES
('Tech Summit 2025',   '2025-03-15', 'UC Main Auditorium',    500.00),
('IT Olympics 2025',   '2025-04-20', 'CCS Building Gym',      300.00),
('Hackathon 2025',     '2025-05-10', 'Computer Lab 301',      200.00);

INSERT INTO Participants (evCode, partFName, partLName, partDRate) VALUES
(1, 'Juan',    'Dela Cruz',  10.00),
(1, 'Maria',   'Santos',     15.00),
(2, 'Pedro',   'Reyes',       5.00),
(2, 'Ana',     'Garcia',     20.00),
(3, 'Carlos',  'Lopez',       0.00);

INSERT INTO Registration (partID, regDate, regFPaid, regPMode) VALUES
(1, '2025-02-01', 450.00, 'Cash'),
(2, '2025-02-05', 425.00, 'Card'),
(3, '2025-03-10', 285.00, 'Cash'),
(4, '2025-03-12', 240.00, 'Card'),
(5, '2025-04-01', 200.00, 'Cash');
