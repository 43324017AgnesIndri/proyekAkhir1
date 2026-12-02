
# HKBP Tiberias Lumban Bulbul Website

<p align="center">
  <strong>Church Information and Administration Website</strong>
  <br>
  A web-based platform developed to support church information and administrative activities.
</p>

<p align="center">
  <img src="assets/homepage.png" width="100%" alt="HKBP Tiberias Homepage">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white">
  <img src="https://img.shields.io/badge/HTML-Frontend-E34F26?logo=html5&logoColor=white">
  <img src="https://img.shields.io/badge/CSS-Styling-1572B6?logo=css3&logoColor=white">
  <img src="https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?logo=javascript&logoColor=black">
</p>

---

## About the Project

HKBP Tiberias Lumban Bulbul Website is a web-based information platform developed to provide accessible information about HKBP Tiberias Lumban Bulbul Church.

The website presents church information, history, organizational structure, congregation activities, worship schedules, and announcements. It also provides an administrative dashboard to help administrators manage website content and church information.

## Website Preview

### 1. Homepage

The homepage provides an overview of HKBP Tiberias, including navigation menus, church information, worship schedules, and important information for visitors.

<p align="center">
  <img src="assets/homepage.png" width="100%" alt="Website Homepage">
</p>

### 2. Admin Dashboard

The administrative dashboard provides an overview of church data and quick access to various management features.

<p align="center">
  <img src="assets/admin-dashboard.png" width="100%" alt="Admin Dashboard">
</p>

### 3. Admin Login

The login page provides an authentication interface for authorized administrators before accessing the administration dashboard.

<p align="center">
  <img src="assets/admin-login.png" width="100%" alt="Admin Login">
</p>

### 4. Church Worship Schedule

This page displays church worship activities, including service names, schedules, days, and worship times.

<p align="center">
  <img src="assets/jadwal-ibadah.png" width="100%" alt="Church Worship Schedule">
</p>

---

## Main Features

### Public Website
- Church Homepage
- Church Profile and History
- Church Organizational Structure
- Vision and Mission
- Congregation Information
- Church News and Announcements
- Worship Schedule
- Church Activities and Services
- Daily Bible Verses
- Gallery and Events

### Administration System
- Admin Authentication and Login
- Administrative Dashboard
- Church Information Management
- Congregation Data Management
- Worship Schedule Management
- Church Program Management
- News and Content Management

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML | Website structure |
| CSS | Website styling |
| JavaScript | Frontend interactions |
| XAMPP | Local development environment |

## Project Structure

```text
PA1_HKBP-Tiberias/
│
├── assets/
│   ├── homepage.png
│   ├── admin-dashboard.png
│   ├── admin-login.png
│   └── jadwal-ibadah.png
│
├── database/
│   └── admin_db.sql
│
├── php/
│   ├── auth/
│   ├── config/
│   └── dashboard.php
│
├── templates/
│
├── index.php
├── Sejarah gereja.php
├── Struktur Gereja.php
├── Visi&misi.php
├── Warta Jemaat.php
├── ayat_harian.php
└── README.md
```

## Installation and Setup

Follow these steps to run the project locally.

### 1. Install XAMPP

Download and install XAMPP, then start:
- Apache
- MySQL

### 2. Clone the Repository

```bash
git clone <YOUR_GITHUB_REPOSITORY_URL>
```

### 3. Move the Project

Move the project folder into:

```text
C:\xampp\htdocs\
```

### 4. Create the Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create a database named `admin_db`.
3. Select the database.
4. Import the SQL file from `database/admin_db.sql`.

### 5. Configure Database Connection

Check the database configuration in:

```text
php/config/koneksi.php
```

Configure the database credentials according to your local MySQL setup.

### 6. Run the Website

Open the following URL in your browser:

```text
http://localhost/PA1_HKBP-Tiberias/
```

### 7. Access the Admin Dashboard

Open the administrator login page:

```text
http://localhost/PA1_HKBP-Tiberias/php/auth/login.php
```

Use an administrator account configured in the database.

---

## Developer

**Agnes Siagian**

Computer Technology Student  
Institut Teknologi DEL

---

<p align="center">
  Developed as an academic web development project.
</p>
