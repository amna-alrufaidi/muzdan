# MUZDAN — Event Services Platform

**Graduation Project | Bilingual Web Application**

## Overview

MUZDAN is a bilingual web-based platform designed to bring event-related services together in one place. It connects customers with service providers and supports service discovery, provider information, booking requests, payment workflows, and communication through a centralized platform.

The system includes three main user roles: customers, service providers, and administrators.

## Main Features

- Arabic and English interfaces
- User registration, login, and account access
- Event service categories, search, filtering, and service details
- Service-provider registration and profile management
- Service packages and availability management
- Booking and booking-history pages
- Payment page with bank-transfer receipt upload
- Customer-provider messaging and service ratings
- Administrator and service-provider dashboards

## Technology Stack

- PHP
- MySQL
- HTML, CSS, JavaScript
- XAMPP and phpMyAdmin for local development

## My Contribution

As a member of the graduation project team, I contributed to system analysis and architecture, database design and integration, and the implementation of key application components. My assigned tasks included:

- Designing the system's three-tier architecture.
- Designing, implementing, and integrating the database with the web pages.
- Developing the booking page.
- Developing the payment page, including bank-transfer receipt upload.
- Developing the service-provider registration page.
- Developing the administrator login page.
- Preparing use-case analysis and supporting project documentation.

## Local Setup

1. Install XAMPP and start Apache and MySQL.
2. Place the project folder inside the XAMPP `htdocs` directory.
3. Create a MySQL database named `muzdan` using phpMyAdmin.
4. Configure the database connection in `db.php`, or set the environment variables shown in `.env.example`.
5. Add the required database tables and sample data before running the application. The database export (`.sql`) is not included in this repository.
6. Open `http://localhost/Muzdan/` in a browser (adjust the folder name if you rename it).

## Repository Notes

- The original project report and visual documentation can be added under `docs/`.
- The `uploads/` directory is intentionally kept empty. User-submitted files from the original local project were excluded from this public package.
- This repository contains the project source files; it does not include a database dump or production payment-gateway credentials.

---

**Project Type:** Graduation Project
**Domain:** Event Services Marketplace
**Languages:** Arabic and English
