-- Sets up the databases this site needs, with the project list. Run once on a new computer.
CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4;
CREATE DATABASE IF NOT EXISTS contact_form CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS portfolio.users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE,
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  role VARCHAR(50) DEFAULT 'user',
  reset_token VARCHAR(255),
  reset_token_expiry DATETIME
);

CREATE TABLE IF NOT EXISTS portfolio.projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  image_path VARCHAR(255),
  more_link VARCHAR(500),
  commits_link VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_form.contact_form (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255),
  service VARCHAR(255),
  message TEXT,
  time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO portfolio.projects (title, description, image_path, more_link, created_at) VALUES
('AgriGenie', 'A team-built online marketplace where farmers sell crops directly to buyers. It includes crop disease detection from photos, price forecasts, weather alerts and chat. Built with Django and TensorFlow.', 'sample/projects/agrigenie.png', '', '2026-12-25'),
('Bananriti: Bangla Spelling Correction', 'A team project that corrects Bangla spelling mistakes using a statistical noisy channel model in Python. I built most of it, from collecting 10,000 news sentences to testing the results. Next step: a BanglaT5 model.', 'sample/projects/bananriti.png', 'https://github.com/tasnim-nz/Bangla_spelling_correction_NLP', '2026-09-19'),
('Upside Down: Tactical Escape', 'A maze escape game inspired by Stranger Things, where AI plays both sides. Eleven plans her moves with Monte Carlo Tree Search, while the Demogorgons hunt her with Minimax and Alpha-Beta pruning.', 'sample/projects/upside-down.jpg', 'https://github.com/TheWorthless11/upside-down-chase', '2026-04-29'),
('Inventory Management System', 'A team-built web app for managing products and categories, with role-based logins, a REST API and automated tests. Built with Spring Boot, Thymeleaf, PostgreSQL and Docker.', 'sample/projects/inventory.png', 'https://github.com/TheWorthless11/inventory-management', '2026-04-04'),
('Space Mission Language', 'A small programming language inspired by space mission commands. Its compiler, built with Flex, Bison and C++, checks types, reports errors and generates intermediate code.', 'sample/projects/sml.png', 'https://github.com/TheWorthless11/space-mission-language', '2026-04-01'),
('Student Management System', 'A web app for managing students, teachers, courses and departments, with secure login and a dashboard. Built with Spring Boot, Thymeleaf and PostgreSQL.', 'sample/projects/student-management.png', 'https://github.com/TheWorthless11/swpm-lab-project', '2026-02-22'),
('Firebase Notes App', 'A SwiftUI notes app with user accounts. Each person sees only their own notes, which are saved in Firebase Cloud Firestore.', 'sample/projects/firebase-notes.png', 'https://github.com/TheWorthless11/firebaseSwift', '2026-02-20'),
('ShiniNoMori Bookstore', 'An online marketplace for buying and selling old books, with user, seller and admin dashboards. Its MySQL database handles ratings, orders and messages with stored procedures and triggers.', 'sample/projects/shininomori.png', 'https://github.com/TheWorthless11/Shininomori', '2025-10-25'),
('Hayat Hadiah', 'An Islamic lifestyle web app with prayer times, a Qibla compass, Quran and Hadith, duas, fasting schedules and a Zakat calculator. Built with Laravel.', 'sample/projects/hayat-hadiah.png', 'https://github.com/TheWorthless11/Hayat_Hadiah', '2025-10-22'),
('Elecledger', 'A desktop electricity billing system for adding customers, calculating bills, recording payments and viewing reports. Built with JavaFX and MySQL.', 'sample/projects/elecledger.png', 'https://github.com/TheWorthless11/Elecledger', '2024-12-20'),
('Numerical Methods Solver', 'A three-person group project that solves equations with numerical methods in C++. I worked on Gaussian elimination, Gauss-Jordan, LU factorization and matrix inversion.', 'sample/projects/numerical-methods.png', 'https://github.com/nahianzarif1/NML_Group_Project', '2024-10-26'),
('Space Invaders Game', 'A console version of the classic space shooter that saves scores to a file. Built in C++ with object-oriented programming.', 'sample/projects/space-invaders.png', 'https://github.com/TheWorthless11/OOP_lab_project_-Space_Invaders_Game-', '2023-10-01'),
('Store Management System', 'A console program where suppliers add products, staff restock them and buyers make purchases. Built in C++ with object-oriented programming.', 'sample/projects/store-management.png', 'https://github.com/TheWorthless11/OOP_project1', '2023-08-08');

UPDATE portfolio.projects SET commits_link = 'https://github.com/tasnim-nz/Bangla_spelling_correction_NLP/commits?author=TheWorthless11'
WHERE title = 'Bananriti: Bangla Spelling Correction';
