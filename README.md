# Afrik Hotel Management System

A PHP and MySQL hotel management system with an admin dashboard and a guest
portal. It is built as a **demo / learning project** and includes sample hotel
operations data so the main workflows can be explored quickly.

![Hotel room](assets/images/rooms/room1.jpg)

## Features

### Admin dashboard

- Dashboard statistics for rooms, guests, bookings and hotel operations
- Rooms and room types
- Bookings and room transfers
- Customers / guests
- Payments, refunds and reports
- Users, roles and permissions
- Hotel settings and data import

### Hotel operations

- Staff, attendance, shifts, leave and payroll
- Housekeeping and maintenance requests
- Inventory and suppliers
- Hotel services, service orders and laundry
- Restaurant orders
- Expenses and daily closing

### Guest portal

- Guest registration and login
- Browse available rooms
- Create and view bookings
- Checkout and invoice pages
- Forgot-password page for guests

## Tech stack

- PHP
- MySQL / MariaDB
- Bootstrap 4
- Font Awesome
- HTML, CSS and JavaScript
- XAMPP recommended for local development

## Quick start (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and
   **MySQL**.
2. Clone or download this repository into your XAMPP `htdocs` folder:

   ```bash
   git clone https://github.com/evrah29-beep/hotel-management-system.git
   ```

3. Open phpMyAdmin and create a database named `hotel_management`.
4. Import the database files in this order:
   - `database/hotel_management_fixed.sql`
   - `database/hotel_operations.sql`
5. Check the database connection in `config/database.php` and update the
   host, database name, username and password for your computer.
6. Open the project in your browser, for example:

   ```text
   http://localhost/hotel-management-system/
   ```

7. On a fresh local install, open `setup.php` once to create the demo admin
   account, then log in from `login.php`.

> **Security warning:** `setup.php` creates a known demo account. Delete or
> disable `setup.php` and change the demo password before using this project
> anywhere public or with real hotel data.

## Demo login

After running `setup.php` on a fresh local database:

| Login name | Password   |
| ---------- | ---------- |
| `afrikhotel` | `admin123` |

This account is only for trying the demo locally. Do not use it in production.

Guest accounts can be created from the guest portal registration page:

```text
http://localhost/hotel-management-system/guest/register.php
```

## Demo data

The repository includes synthetic demo data for exploring the operations
modules:

- `database/hotel_5_year_demo_data.zip`
- CSV files in `database/hotel_5_year_demo_data/`

After importing the SQL files, open **Admin → Settings → Import Hotel Data**
and upload the ZIP file. The demo dataset is synthetic test data, not real
hotel records. See `database/README.txt` for import notes and known CSV
limitations.

## API

### Admin login API

```http
POST /api/login.php
Content-Type: application/json
```

Request:

```json
{
  "username": "afrikhotel",
  "password": "admin123"
}
```

Example with cURL:

```bash
curl -i -X POST http://localhost/hotel-management-system/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"username":"afrikhotel","password":"admin123"}'
```

Successful response:

```json
{
  "success": true,
  "message": "Login successful.",
  "user": {
    "id": 1,
    "name": "System Admin",
    "role": "Admin"
  }
}
```

The API uses the same PHP session as the web login page. Invalid credentials
return HTTP `401` with a generic error message.

## Project structure

```text
hotel-management-system/
├── admin/          Admin pages: bookings, rooms, customers, payments, reports
│   ├── bookings/
│   ├── customers/
│   ├── dashboard/
│   ├── operations/ Staff, housekeeping, inventory, payroll and more
│   ├── payments/
│   ├── reports/
│   ├── rooms/
│   ├── settings/
│   └── users/
├── api/            JSON API endpoints
├── assets/         CSS and images
├── config/         Database configuration
├── database/       SQL files and synthetic demo data
├── guest/          Guest portal pages
├── includes/       Shared header, sidebar, navbar, footer and auth check
├── index.php       Admin dashboard
├── login.php       Admin login page
├── logout.php      Admin logout
└── setup.php       One-time demo admin setup (remove after use)
```

## Notes for a real deployment

This repository is a demo. Before using it for a real hotel:

- Remove or protect `setup.php`.
- Change every demo password.
- Keep database credentials out of public code and use environment variables.
- Serve the site over HTTPS.
- Add CSRF protection, login rate limiting and regular database backups.
- Review user roles and permissions before giving staff access.

## Author

Built by **Ella** as a hotel management demo project.

Portfolio: https://ella23.ai.studio/
