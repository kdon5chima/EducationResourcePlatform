📚 Education Resource Platform

Education Resource Platform is a web-based application designed for teachers and school management to easily upload, organize, and manage academic resources.
It provides a centralized system for handling E-Notes, Exam Papers, Lesson Plans, and Continuous Assessment (CA) Tests, making school resource management more efficient and organized.

✨ Features

📘 E-Notes Management: Upload and categorize digital notes for different subjects.

📝 Exam Papers: Store, manage, and retrieve exam papers with ease.

📂 Lesson Plans: Create and maintain structured lesson plans.

🧮 CA Tests: Record, update, and organize Continuous Assessment (CA) test files.

🔐 Role-Based Access Control: Separate privileges for teachers and administrators.

☁️ Centralized Storage: All resources stored securely in one location.

🛠️ Tech Stack
Layer	Technology
Frontend	HTML, CSS, JavaScript, Bootstrap
Backend	PHP (Core PHP / Laravel optional)
Database	MySQL
Server	Apache (XAMPP / WAMP / LAMP)
Authentication	PHP Sessions / Login System
🚀 Installation & Setup

Clone the repository:

git clone https://github.com/yourusername/education-resource-platform.git


Move the project to your server directory:

For XAMPP: C:\xampp\htdocs\education-resource-platform

For WAMP: C:\wamp\www\education-resource-platform

Import the database:

Open phpMyAdmin

Create a new database (e.g., education_db)

Import the .sql file located in the /database folder

Configure the connection:
Edit the config.php file and update your database credentials:

$host = "localhost";
$user = "root";
$password = "";
$database = "education_db";


Run the application:
Open your browser and go to:

http://localhost/education-resource-platform

📁 Project Folder Structure
education-resource-platform/
│
├── assets/                 # CSS, JavaScript, and image files
├── database/               # SQL file for database setup
├── uploads/                # Uploaded files (E-notes, Exam papers, etc.)
│   ├── enotes/
│   ├── exam_papers/
│   ├── lesson_plans/
│   └── ca_tests/
├── includes/               # Reusable components (header, footer, navbar)
├── config.php              # Database connection settings
├── index.php               # Main dashboard or landing page
├── login.php               # User login page
├── register.php            # User registration page (if applicable)
├── upload.php              # Handles file uploads
├── manage_resources.php    # Resource management logic
└── README.md               # Project documentation

🏫 Purpose

This platform is built to help schools and educators:

Manage and access digital teaching materials easily.

Simplify lesson planning and assessment preparation.

Maintain accurate and organized academic records.

Enhance collaboration among teachers and departments.

🤝 Contributing

Contributions are welcome!

Fork the repository

Create a new branch (feature/your-feature-name)

Commit your changes

Submit a pull request

📄 License

This project is licensed under the MIT License — see the LICENSE
 file for details.<img width="899" height="681" alt="uploadin pr" src="https://github.com/user-attachments/assets/aab44fbd-511a-4937-a920-4995a191b4cc" />
<img width="808" height="542" alt="upload" src="https://github.com/user-attachments/assets/9217acb0-d4c6-40dc-8f3e-6c932a25769f" />
<img width="899" height="681" alt="upload sub" src="https://github.com/user-attachments/assets/0beefdeb-44a9-4516-a5b8-f1eb057fd1fe" />
<img width="899" height="627" alt="search and downloard" src="https://github.com/user-attachments/assets/fa581dec-54b1-41c2-af41-6f1baa2c0bf8" />
<img width="899" height="627" alt="registeration" src="https://github.com/user-attachments/assets/67427ed6-6700-48fa-9294-ee113d759890" />
<img width="830" height="506" alt="list" src="https://github.com/user-attachments/assets/73c1a416-4c4c-410f-87a3-09e078e36833" />
<img width="899" height="627" alt="download" src="https://github.com/user-attachments/assets/4d631a00-b487-4faa-bfc8-c7364e32426f" />
<img width="533" height="341" alt="login" src="https://github.com/user-attachments/assets/6d93f242-0bd6-434d-b36b-dac2ba1073c0" />
