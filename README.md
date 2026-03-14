🎓 Student Management System

A Full Stack CRUD (Create, Read, Update, Delete) Web Application built using HTML, CSS, JavaScript, PHP, and MySQL.

This system allows users to add, view, update, and delete student records through a clean and user-friendly interface.

📌 Project Overview

The Student Management System demonstrates how frontend and backend communicate through APIs.

Users can:

➕ Add new students

👀 View all students

✏️ Update student information

❌ Delete students with confirmation

📋 Manage records easily

The application uses a simple API-based architecture where the frontend interacts with PHP APIs and stores data in MySQL.

🚀 Features

✔ Add new student records
✔ View students in card layout
✔ Update student details using modal popup
✔ Delete student with confirmation message
✔ API-based backend system
✔ Responsive and clean UI

🏗 System Architecture
Frontend (HTML, CSS, JS)
        ↓
PHP API Layer
        ↓
MySQL Database

Frontend sends HTTP requests using Fetch API to PHP backend APIs which perform database operations.

📂 Project Structure
student_management
│
├── backend
│   ├── create.php
│   ├── read.php
│   ├── update.php
│   ├── delete.php
│   └── db.php
│
├── frontend
│   ├── index.html
│   ├── add.html
│   ├── view.html
│   ├── manage.html
│   └── style.css
│
└── README.md
⚙️ System Requirements

Install the following software before running the project.

1️⃣ Local Server

Download MAMP

https://www.mamp.info/en/downloads/

OR

Download XAMPP

https://www.apachefriends.org/index.html

2️⃣ API Testing Tool

Download Postman

https://www.postman.com/downloads/

3️⃣ Web Browser

Any modern browser:

Google Chrome

Microsoft Edge

Firefox

🗄 Database Setup
Step 1 — Open phpMyAdmin
http://localhost/phpMyAdmin
Step 2 — Create Database

Create a database named:

student_management
Step 3 — Create Students Table

Run this SQL query:

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(100),
    phone VARCHAR(20)
);
🔌 Database Configuration

Database connection is located in:

backend/db.php

Example configuration:

$host = "localhost";
$username = "root";
$password = "root";
$database = "student_management";

If using XAMPP, password may be empty:

$password = "";
▶️ Running the Project
Step 1

Start your server.

Open MAMP / XAMPP and start:

Apache

MySQL

Step 2

Place the project folder inside:

For MAMP

htdocs/student_management

For XAMPP

htdocs/student_management
Step 3

Open the project in browser:

http://localhost/student_management/frontend/index.html
🌐 Application Pages
🏠 Home Page
http://localhost/student_management/frontend/index.html

Contains three cards:

Add Student

View Students

Manage Students

➕ Add Student
http://localhost/student_management/frontend/add.html

Allows adding new student records.

👀 View Students
http://localhost/student_management/frontend/view.html

Displays all students in elegant cards showing:

ID

Name

Email

Course

Phone

⚙️ Manage Students
http://localhost/student_management/frontend/manage.html

Allows:

Updating student using modal popup

Deleting student with confirmation

Example message:

Are you sure you want to delete student ID: 5?
🔗 API Endpoints

Base API URL

http://localhost/student_management/backend
📡 API Requests (Postman)
➕ Create Student

Method

POST

URL

http://localhost/student_management/backend/create.php

Body (JSON)

{
  "name": "Ali Khan",
  "email": "ali@email.com",
  "course": "Computer Science",
  "phone": "03001234567"
}
📖 Read Students

Method

GET

URL

http://localhost/student_management/backend/read.php
✏️ Update Student

Method

POST

URL

http://localhost/student_management/backend/update.php

Body

{
  "id": 1,
  "name": "Ali Khan",
  "email": "ali@email.com",
  "course": "Software Engineering",
  "phone": "03001234567"
}
❌ Delete Student

Method

POST

URL

http://localhost/student_management/backend/delete.php

Body

{
  "id": 1
}
📷 Screenshots

You can add screenshots here for better project presentation.

Example:

Home Page

(screenshot here)

Add Student Page

(screenshot here)

View Students Page

(screenshot here)

Manage Students Page

(screenshot here)

🎯 Learning Outcomes

Through this project you will learn:

Full Stack CRUD Application Development

PHP API Development

Fetch API integration

MySQL Database operations

Frontend and backend communication

API testing using Postman

🔮 Future Improvements

Possible improvements:

🔍 Search student functionality

📄 Pagination

🔐 Authentication system

📊 Admin dashboard

🎨 Advanced UI framework

👨‍💻 Author

Developed by

Noor Mughal

📜 License

This project is created for educational purposes.
