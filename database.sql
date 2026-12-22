-- Tribal Language Translator - MySQL database
-- Import this file in phpMyAdmin (XAMPP) to create the database.

CREATE DATABASE IF NOT EXISTS tribal_translator
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tribal_translator;

CREATE TABLE IF NOT EXISTS translations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  source_text VARCHAR(255) NOT NULL,
  from_lang VARCHAR(50) NOT NULL,
  to_lang VARCHAR(50) NOT NULL,
  translated_text VARCHAR(255) NOT NULL
);

-- Sample data (from the project report). Add more verified phrases here.
INSERT INTO translations (source_text, from_lang, to_lang, translated_text) VALUES
('hello how are you', 'English', 'Ahirani', 'Tu kasa ahasi?'),
('tu kasa ahasi', 'Ahirani', 'English', 'Hello, how are you?'),
('good morning', 'English', 'Gondi', 'Shubh Prabhat'),
('shubh prabhat', 'Gondi', 'English', 'Good morning');
