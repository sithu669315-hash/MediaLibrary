# MediaLibrary

A web-based media library management system for organizing, managing, and accessing media content through a simple and user-friendly interface.

## 📌 Project Overview

MediaLibrary is a PHP-based web application developed to practice and demonstrate backend development concepts such as:

* Object-Oriented Programming (OOP)
* MVC Architecture
* Database Design
* SQL Queries
* Authentication and Authorization
* Repository Pattern
* Service Layer
* Clean Code
* Separation of Concerns

The project allows users to browse, manage, and organize media items through a structured web interface.

---

## ✨ Features

* User authentication
* User registration and login
* Browse media items
* View media details
* Search media
* Category management
* Media recommendations
* Database-driven content
* Responsive user interface

---

## 🛠️ Technologies

### Backend

* PHP
* MySQL 
* Composer

### Frontend

* HTML5
* CSS3
* JavaScript

### Development Tools

* Git
* GitHub
* VS Code
* XAMPP

---

## 📋 Requirements

Before running this project, make sure you have:

* PHP 8.x or later
* MySQL 
* Apache
* Composer
* Git
* XAMPP or another PHP development environment

---

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/medialibrary.git
```

### 2. Navigate to the project

```bash
cd Medialibrary-MVC-
```

### 3. Install Composer dependencies

```bash
composer install
```

### 4. Configure the database

Create a MySQL database:

```sql
CREATE DATABASE database01;
```

Import the database schema from the project's SQL file.

### 5. Configure environment settings

Create your environment/configuration file and configure:

```text
DB_HOST=localhost
DB_NAME=Database01
DB_USER=root
DB_PASSWORD=
```

Update the values according to your local environment.

### 6. Start the application

If you are using XAMPP:

1. Start Apache.
2. Start MySQL.
3. Place the project inside:

```text
xampp/htdocs/
```

4. Open the project in your browser.

Example:

```text
http://localhost/MediaLibrary-MVC-
```

---

## 📂 Project Structure

```text
MediaLibrary-MVC-/
│
├── config/
│   └── database.php
│
├── controller/
│   └── ...
│
├── model/
│   └── ...
│
├── repository/
│   └── ...
│
├── service/
│   └── ...
│
├── view/
│   ├── layout/
│   └── ...
│
├── public/
│   └── ...
│
├── inc/
│   └── ...
│
├── vendor/
│
├── composer.json
├── composer.lock
├── README.md
└── ...
```

> The exact structure may differ depending on the current implementation.

---

## 🏗️ Architecture

The project follows an MVC-style architecture with separation between different responsibilities.

```text
Request
   ↓
Controller
   ↓
Service
   ↓
Repository
   ↓
Database
```

### Controller

Handles HTTP requests and coordinates application flow.

### Service

Contains business logic and application rules.

### Repository

Responsible for database access and queries.

### Model

Represents application data and domain objects.

### View

Responsible for presenting data to the user.

This structure helps keep the code maintainable, testable, and easier to extend.

---

## 🔐 Security Considerations

The project applies common web security practices such as:

* Password hashing
* Prepared SQL statements
* Authorization checks
* Protection against SQL injection

---

## 🎯 Project Goals

This project was created to strengthen practical software development skills, especially:

* PHP backend development
* OOP
* MVC
* Database design
* SQL
* Clean Architecture concepts
* SOLID principles
* Git and GitHub
* Real-world project organization

---

## 🔮 Future Improvements

Possible future improvements include:
* Input validation
* Session-based authentication
* RESTful API
* Advanced search and filtering
* Pagination
* Admin dashboard
* Role-based access control
* Unit testing
* API documentation
* Docker support
* Improved UI/UX

---

## 👨‍💻 Author

**Si Thu Hein Htet**

Computer Science Student | Junior Software Developer

* GitHub: `https://github.com/sithu669315-hash`
* Portfolio: `https://software-engineer-portfolio-pi.vercel.app/`
* Email: `sithu669315@gmail.com`

---

## 📄 License

This project is for educational and portfolio purposes.
