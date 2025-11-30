🚀 PHP REST API Authentication (Core PHP + MySQL + JWT)

A clean, lightweight, and secure REST API authentication system built using Core PHP, MySQL, and JWT (JSON Web Tokens) — without any frameworks.
This project supports user registration, login, token generation, refresh tokens, and protected routes.

📦 PHP_REST_API_AUTH_PROJECT
├── 📁 api
│   ├── 📝 register.php
│   ├── 📝 login.php
│   ├── 📝 profile.php
│   └── 📝 refresh.php
│
├── 📁 config
│   └── ⚙️ db.php
│
├── 📁 helpers
│   ├── 🔐 auth.php
│   └── 🔑 jwt.php
│
├── 📁 public
│   ├── 🏠 home.php
│   ├── 📄 index.php
│   ├── 🔐 login.php
│   └── 🧾 register.php
│
└── 📘 README.md


🔥 Features

✔ User Registration
✔ User Login
✔ JWT Access Token + Refresh Token
✔ Token Expiry & Validation
✔ Protected Profile Route
✔ Secure Password Hashing using bcrypt
✔ SQL Injection Protection (Prepared Statements)
✔ No Framework — Pure Core PHP
✔ Clean, Modern, Scalable Structure

🛠 Technologies Used

PHP 7+ / 8+

MySQL

JWT (Firebase JWT or Custom Implementation)

Apache - XAMPP 

❗ Installation & Setup
1. Download or Clone the Project
   git clone https://github.com/a-rehman26/PHP_rest_api_auth_working
   cd PHP_rest_api_auth_working

2. Create MySQL Database
Create a new database:
  CREATE DATABASE api_auth_php;
  users.sql db file is already in config folder

License

This project is open-source.
Feel free to use and modify it.
