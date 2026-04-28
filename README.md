# 📌 PHP Authentication System (Laravel + JWT + OTP)

A secure backend authentication system built using **Laravel, MySQL, JWT, and OTP verification (Email & Mobile)**.  
This project demonstrates a complete authentication workflow including registration, OTP login, and password management.

---

# 🚀 Project Overview

This system includes:

- User Registration with validation
- OTP Generation (Email & Mobile)
- OTP Verification & Login
- JWT Token Authentication
- Password Verification
- Secure Password Change

All timestamps are stored in **Asia/Kolkata (IST)** timezone.

---

# 🛠️ Tech Stack

- PHP (Laravel Framework)
- MySQL Database
- JWT Authentication (`tymon/jwt-auth`)
- bcrypt Password Hashing
- Postman (API Testing)

---

# 📂 Features

## 👤 User Management
- Register user with email & mobile
- Unique email and mobile validation
- Profile image stored as Base64 string

## 🔐 Authentication System
- OTP-based login system
- JWT token generation
- Stateless authentication

## 📩 OTP System
- 6-digit OTP generation
- Separate OTP for email & mobile
- OTP expiry (5 minutes)
- OTP reuse prevention

## 🔑 Password Security
- bcrypt hashing
- Password verification API
- Secure password change using JWT

## 📊 Tracking
- Login attempt count
- OTP usage tracking

---

# 📡 API Endpoints

## 🔹 Auth APIs

### 1. Register User


### 2. Generate OTP Again


### 3. Verify OTP + Login


---

## 🔹 Password APIs

### 4. Verify Password


### 5. Change Password (JWT Protected)


---

#  API Request Examples

##  Register User
{
  "mobile": "9876543210",
  "email": "test@example.com",
  "profile_image": "base64-image-data",
  "password": "password123"
}


## Generate OTPr
{
  "email": "test@example.com"
}

OR

{
  "mobile": "9876543210"
}

## Verify OTP + Login
{
  "email": "test@example.com",
  "otp": "123456"
}

## Verify Password
{
  "email": "test@example.com",
  "password": "password123"
}

## Change Password
{
  "old_password": "password123",
  "new_password": "newpassword123",
  "confirm_password": "newpassword123"
}

## Headers:
Authorization: Bearer <JWT_TOKEN>
Content-Type: application/json
🔒 Security Features
bcrypt password hashing
JWT authentication middleware
OTP expiry (5 minutes)
OTP single-use enforcement
SQL injection protection (Eloquent ORM)
Input validation

## Timezone Handling
All timestamps are stored in:
Asia/Kolkata (IST)

Example:

$date = new DateTime('now', new DateTimeZone('Asia/Kolkata'));


## Testing (Postman)
Steps:
Import postman_collection.json
Run APIs in order:
Register User
Generate OTP
Verify OTP (Login)
Verify Password
Change Password


## Project Structure
php-auth-assignment/
│
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   └── PasswordController.php
│   └── Models/
│       └── User.php
│
├── routes/
│   └── api.php
│
├── database/
│   └── migrations/
│
├── postman_collection.json
├── README.md
├── .env.example
└── composer.json

## Setup Instructions
composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve

## Postman Collection

Import this file into Postman:

postman_collection.json

It contains all APIs for testing.

🧑‍💻 Author

PHP Developer Assignment Project
Built as part of backend evaluation.

## Key Highlights

✔ Secure authentication system
✔ OTP-based login flow
✔ JWT implementation
✔ bcrypt password encryption
✔ Clean REST API structure
✔ Production-level validation

## Conclusion

This project demonstrates a complete backend authentication system using Laravel, including:
Secure login flow
OTP verification
JWT authentication
Password management
