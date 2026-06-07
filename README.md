# Medilab Clinic Management Website

Medilab is a responsive PHP/MySQL clinic website built as a portfolio-ready healthcare demo. It combines a polished public clinic website with patient registration, patient login, appointment requests, visit history, and an admin/doctor dashboard for managing patients and appointments.

## Features

- Premium responsive landing page for a medical clinic
- Patient registration and login
- Doctor/admin login
- Appointment request workflow
- Contact/review form stored in MySQL
- Patient records and visit history
- Admin dashboard for patients, appointments, and visits
- Responsive layouts for desktop, tablet, and mobile
- Bootstrap, Bootstrap Icons, Font Awesome, AOS, Swiper, and GLightbox assets included locally

## Tech Stack

- PHP
- MySQL / MariaDB
- PDO database access
- Bootstrap 5
- HTML, CSS, JavaScript
- XAMPP-compatible local setup

## Project Structure

```text
assets/                 Frontend CSS, JS, images, and vendor assets
forms/                  Contact form handler
config.php              Local database connection
config.example.php      Safe database configuration template
ordinance (3).sql       Demo database schema and sample data
index.php               Public landing page
index1.php              Logged-in patient landing page
login.php               Doctor/admin login
loginPatient.php        Patient login
register.php            Patient registration
dashboard.php           Admin dashboard
doctorDashboard.php     Appointment dashboard
patientdashboard.php    Patient management
visits.php              Patient visit history
```

## Local Setup

1. Install XAMPP.
2. Place the project folder in `htdocs`, for example:

```text
C:\xampp\htdocs\finalprojectphp
```

3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin and create a database named:

```text
ordinance
```

5. Import the SQL file:

```text
ordinance (3).sql
```

6. Check database settings in `config.php`. By default it uses:

```text
Host: localhost
Database: ordinance
User: root
Password: empty
```

7. Open the project in the browser:

```text
http://localhost/finalprojectphp/index.php
```

## Demo Logins

After importing the included SQL file, you can use these demo accounts:

```text
Doctor/admin login
URL: http://localhost/finalprojectphp/login.php
Username: demo_doctor
Password: demo123

Patient login
URL: http://localhost/finalprojectphp/loginPatient.php
Username: demo_patient
Password: demo123
```

## Demo Notes

This project is intended as a portfolio/demo application. It uses sample medical and user data from the included SQL file. Do not use real patient data in this demo database.

Before using this as a real production healthcare system, add a full security hardening pass, including CSRF protection, stricter authorization checks, audit logging, production hosting configuration, HTTPS, backups, and privacy compliance review.

## Portfolio Positioning

You can present this project as:

> A responsive clinic management website with patient registration, appointment requests, doctor/admin dashboards, and patient visit history built with PHP, MySQL, Bootstrap, and custom UI polish.

## License

This project is provided for portfolio and educational use.
