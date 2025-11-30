# 🎓 Dynamic Student Registration System

A responsive Student Registration Form built with *HTML, CSS, JavaScript, and PHP*. 

This project features a dynamic frontend that adjusts input fields based on user selection (e.g., hiding/showing academic details) and performs real-time calculations and validation before sending data to a MySQL database.

## 🚀 Features

* *Dynamic Field Toggling:* * If "Matric" or "Intermediate" is selected, fields for Marks, Roll Number, and Percentage appear.
    * If "Bachelor" or "Master" is selected, these fields remain hidden and are not required.
* *Real-time Logic:* * *Auto-Calculation:* Automatically calculates the percentage as the user types obtained/total marks.
    * *Validation:* Prevents users from entering "Obtained Marks" higher than "Total Marks" with visual error feedback.
* *Backend Integration:*
    * Connects to a MySQL database using PHP.
    * Handles NULL values for optional fields automatically.
* *Responsive Design:* Looks good on mobile and desktop.

## 🛠 Tech Stack

* *Frontend:* HTML5, CSS3, JavaScript (Vanilla)
* *Backend:* PHP
* *Database:* MySQL

## ⚙ How to Run Locally

Since this project requires a server to handle the PHP and Database connection, follow these steps:

1.  *Install XAMPP* (or WAMP/MAMP).
2.  Clone or download this repository into your htdocs folder (e.g., C:\xampp\htdocs\student-form).
3.  Start *Apache* and *MySQL* from the XAMPP Control Panel.

### 🗄 Database Setup
Since the database file is not included in the repository, you must create it locally:

1.  Go to *phpMyAdmin* (http://localhost/phpmyadmin).
2.  Create a new database named: school_db
3.  Run the following SQL command in the SQL tab to create the table:

```sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    qualification VARCHAR(50) NOT NULL,
    obtained_marks INT DEFAULT NULL,
    total_marks INT DEFAULT NULL,
    percentage DECIMAL(5,2) DEFAULT NULL,
    roll_number VARCHAR(50) DEFAULT NULL,
    passing_year INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);