Project 2 - Media World Quiz App

----------

This project is a quiz application built using PHP, MySQL, HTML, CSS, and JavaScript.  
The application allows users to take quizzes from different categories, create accounts, save scores, and view leaderboard rankings.

The quiz questions are loaded from a JSON and randomized every time the user starts a quiz (I decided to make three types of selections, Media/World/Mixed

-----------

Features

Main Features:
- Home page with quiz category selection
- Quiz page with randomized 10 question quizzes (aligns with the category selected)
- Results page showing the finalized score
- Questions pulled from the JSON question bank
- 2 types of category questions including a mixed quiz option

User Features: 
- User signup system
- User login/logout system
- Password hashing for account security (I'm glad I did this after we went over it in class)
- Logged-in users can save scores while those who aren't will be prompted to log in.
- A previous attempts page showing when/what their older attempts were for what category
- And a leaderboard showing each user's top scores from each category.

Extra Features: 
- Randomized questions each playthrough
- Basic CSS Style
- 300 second timer (5 minutes, 30 seconds per question makes it pretty lax to get through, will autosubmit when done)

----------

Tech Used
- HTML
- CSS
- JavaScript
- PHP
- MySQL

----------

How to Run the Project

-AMPPS is what I'm used to and PHP and MySQL is needed too. Make sure Apache and MySQL are turned on. 

-Make sure the project is in the right folder (C:\Program Files\Files\Ampps\www\) then open http://localhost/proj2/index.php in the browser

----------

Database Setup

Go to phpMyAdmin and run the following SQL commands:

CREATE DATABASE quiz_app;

USE quiz_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(50),
    score INT NOT NULL,
    total_questions INT NOT NULL,
    category VARCHAR(50),
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

This creates the quiz_app database along with the users and scores tables required for the project.
