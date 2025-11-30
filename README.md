PHP REST API Authentication (Core PHP + MySQL + JWT)

This project is a lightweight REST API authentication system built using Core PHP, MySQL, and JWT (JSON Web Tokens)—without any frameworks.
It includes secure user registration, login, token generation, token refreshing, and protected routes.

🚀 Features

User Registration

User Login

JWT Token Generation

JWT Token Validation & Middleware

Access Token + Refresh Token System

Secure Password Hashing (password_hash)

Protected Profile Route

Clean Folder Structure

Core PHP (no frameworks)

📁 Project Structure
PHP_REST_API_AUTH_PROJECT/
│
├── api/
│   ├── login.php
│   ├── profile.php
│   ├── refresh.php
│   └── register.php
│
├── config/
│   └── db.php
│
├── helpers/
│   ├── auth.php
│   └── jwt.php
│
├── public/
│   ├── home.php
│   ├── index.php
│   ├── login.php
│   └── register.php
│
└── README.md

🛠 Technologies Used

Core PHP 7+ / 8+

MySQL

JWT (Firebase JWT Library or Custom Implementation)

Apache (XAMPP / LAMP / WAMP)

⚙️ Setup Instructions
1️⃣ Clone the Project
git clone https://github.com/your-repo/php-rest-auth.git
cd php-rest-auth

2️⃣ Configure Database

Create a database:

CREATE DATABASE auth_api;


Import your SQL file if available.

Configure credentials inside:

config/db.php


Example:

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "auth_api";

🔐 JWT Configuration

Inside:

helpers/jwt.php


Set your secret key:

$secret_key = "YOUR_SECRET_KEY_HERE";

📌 API Endpoints
1. Register

POST /api/register.php

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "123456"
}

2. Login

POST /api/login.php

{
  "email": "john@example.com",
  "password": "123456"
}


Response:

{
  "status": true,
  "access_token": "xxxxx",
  "refresh_token": "xxxxx"
}

3. Access Protected Profile

GET /api/profile.php
Headers:

Authorization: Bearer <access_token>

4. Refresh Token

POST /api/refresh.php

{
  "refresh_token": "xxxxx"
}

🧪 Testing the API

You can test using:

Postman

Thunder Client (VS Code)

Curl

Example:

curl -H "Authorization: Bearer ACCESS_TOKEN" http://localhost/api/home.php

📌 Security Implementations

Passwords stored using:

password_hash($password, PASSWORD_BCRYPT);


JWT tokens signed + expiry handled

Token validation middleware

SQL injection protection using prepared statements

📄 License

This project is open-source. Feel free to use and modify it.