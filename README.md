# Tango Taxi Sri Lanka — Tourism E-Commerce Platform

Full-stack tourism & taxi booking e-commerce web application built with **PHP 8+**, **MySQL (PDO)** with **SQLite fallback**, and **Tailwind CSS**.

## Quick Start (Local Preview)
```bash
php -S localhost:8000 router.php
```
Then open `http://localhost:8000` in your browser.

If MySQL is not running, the app automatically initializes a local SQLite database at `storage/database.sqlite` with sample tours, categories, and demo accounts:
- **Admin**: `admin@tangotaxisrilanka.com` / `admin123`
- **Customer**: `traveler@example.com` / `password123`

## Environment Variables (MySQL)
Set these environment variables for MySQL:
- `DB_HOST` (default: `127.0.0.1`)
- `DB_PORT` (default: `3306`)
- `DB_NAME` (default: `tangotaxisrilanka`)
- `DB_USER` (default: `root`)
- `DB_PASSWORD` (default: ``)
