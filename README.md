# GUVI Web App

## Overview

This is a complete responsive web application built for the GUVI assignment. It features user registration, login, and profile management with secure authentication using JWT tokens stored in browser localStorage. The backend uses PHP REST APIs with MySQL for user credentials (passwords hashed), MongoDB for profile data, and Redis for token session tracking and blacklisting.

## Features

- User registration and login
- JWT-based authentication
- Profile management (bio and email updates)
- Responsive design with Bootstrap 5
- Minimal, clean UI with system and Google fonts
- Secure password hashing and prepared statements
- Token blacklisting on logout

## Technologies Used

- **Frontend**: HTML, CSS, Bootstrap 5, jQuery (AJAX only, no form submissions)
- **Backend**: PHP REST APIs, JWT authentication
- **Databases**: MySQL (users), MongoDB (profiles), Redis (token blacklist)
- **Security**: Password hashing, JWT validation, CORS headers

## Local Setup Instructions

### Prerequisites
- PHP 7.4+ with PDO, Redis, and MongoDB extensions
- MySQL 5.7+
- MongoDB 4.0+
- Redis 5.0+
- Web server (Apache/Nginx) or PHP built-in server

### Steps
1. **Clone or Download** the project to your local environment.

2. **Database Setup**:
   - Create MySQL database: `guvi_app`
   - Run: `mysql -u root -p guvi_app < sql/schema.sql`
   - For MongoDB: Create database `guvi_app` and import: `mongoimport --db guvi_app --collection profiles --file mongo/seed_profiles.json`

3. **Configuration**:
   - Update `php/config.php` with your database credentials if needed.

4. **Start Services**:
   - MySQL, MongoDB, Redis
   - Serve the project (e.g., `php -S localhost:8000` in project root)

5. **Access**:
   - Open `http://localhost:8000/index.html` in browser.

## Deployment Instructions

### Heroku (Recommended)
1. Create Heroku app with PHP buildpack.
2. Add MongoDB Atlas and Redis Cloud add-ons.
3. Set environment variables for DB connections.
4. Deploy code via Git or Heroku CLI.

### AWS
1. EC2 instance with LAMP stack + MongoDB/Redis.
2. Configure VPC, security groups.
3. Upload code, set up databases.
4. Use CloudFront for CDN if needed.

Ensure production settings: change JWT secret, use HTTPS, etc.

## Demo Credentials

For testing, create a user with:
- Username: demo
- Email: demo@example.com
- Password: demo123

## Security Notes

- Passwords hashed with `password_hash()`.
- All MySQL queries use PDO prepared statements.
- JWT tokens validated and blacklisted in Redis.
- No mixed languages in files.

## File Structure

```
/
├── index.html
├── css/styles.css
├── js/app.js
├── php/
│   ├── config.php
│   ├── helpers.php
│   ├── register.php
│   ├── login.php
│   ├── profile.php
│   └── logout.php
├── sql/schema.sql
└── mongo/seed_profiles.json
```

## API Endpoints

- `POST /php/register.php` - Register user
- `POST /php/login.php` - Login, return JWT
- `GET /php/profile.php` - Get profile (auth required)
- `POST /php/profile.php` - Update profile (auth required)
- `POST /php/logout.php` - Logout, blacklist token

## Submission Instructions

- Ensure all files are present and code is production-ready.
- Test all functionalities: register, login, profile update, logout.
- No missing dependencies; app should run out-of-the-box with proper setup.