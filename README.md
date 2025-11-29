
A premium, modern gym management system built with PHP, MySQL, and Tailwind CSS.

## Features

- **Admin Dashboard**: Manage members, track stats, and renew memberships.
- **Member Dashboard**: View membership status, days remaining, and start/end dates.
- **Auto-Expiry**: Memberships automatically expire after 30 days.
- **Modern UI**: Dark mode design with glassmorphism and neon accents.

## Application Preview

### Login Page
![Login Page](assets/images/login.png)

### Admin Dashboard
![Admin Dashboard](assets/images/dashboard.png)

### Member Dashboard
![Member Dashboard](assets/images/member.png)

## Setup Instructions

1.  **Database Setup**:
    -   Create a new MySQL database named `gym_app`.
    -   Import the `database.sql` file into your database.
    -   *Optional*: Update `api/config.php` if your database credentials differ from the default (root/empty).

2.  **Run the App**:
    -   Place the project folder in your web server's root directory (e.g., `C:/laragon/www/gym`).
    -   Open your browser and navigate to `http://localhost/gym`.

3.  **Default Login**:
    -   **Admin**: You need to manually create an admin user in the database or register a user and change their role to 'admin' in the `users` table.
        -   Register a new user via the app.
        -   Go to database -> `users` table -> change `role` from 'member' to 'admin'.
    -   **Member**: Register a new account via the "Join Now" link.

## Project Structure

-   `api/`: Backend PHP scripts (Auth, Members, Dashboard).
-   `assets/`: CSS, JS, and images.
-   `index.php`: Login page.
-   `register.php`: Registration page.
-   `admin_dashboard.php`: Admin interface.
-   `member_dashboard.php`: Member interface.
-   `database.sql`: Database schema.

## Requirements

-   PHP 7.4+
-   MySQL 5.7+
-   Web Server (Apache/Nginx/Laragon/XAMPP)
