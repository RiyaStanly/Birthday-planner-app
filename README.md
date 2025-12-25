# Birthday Planner Web Application

**Developed for: Pillai College of Engineering (Feb 2022 - Mar 2022)**

## Project Overview
This is a dynamic web-based Birthday Planner application designed to help users organize and manage birthday events seamlessly. 

### Key Highlights:
- **Responsive Front-End**: Built using HTML, CSS, JavaScript, and Bootstrap for an interactive and modern user experience.
- **Robust Backend**: Implemented with PHP and MySQL for secure user authentication, event scheduling, and theme customization.
- **Database Driven**: Efficiently stores and retrieves event details using a database-driven architecture optimized for local XAMPP environments.
- **USability Focused**: Features clear navigation, customizable themes, and real-time event updates to enhance user engagement.

## Features
- **User Authentication**: Secure register, login, and logout.
- **Event Management**: Create, view, edit, and delete birthday events.
- **Search & Filter**: Find events by name or venue, and filter by theme or date.
- **Theme System**: Custom styling for different event themes (Classic, Elegant, etc.).
- **Real-time Updates**: "Upcoming Events" section refreshes automatically via AJAX.
- **Countdown Timer**: Live countdown to the event start time.
- **Security**: Prepared statements (PDO), CSRF protection, and XSS prevention.

---

## Technical Requirements
- **XAMPP** (or any LAMP/WAMP/MAMP stack with PHP 7.4+ and MySQL).
- **Web Browser** (Chrome, Firefox, Edge, etc.).

---

## Setup Instructions

### 1. Database Setup
1. Start **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open your browser and go to `http://localhost/phpmyadmin`.
3. Create a new database named `birthday_planner`.
4. Click on the `birthday_planner` database.
5. Go to the **Import** tab.
6. Choose the `database.sql` file from the project folder.
7. Click **Go** (at the bottom) to import the tables and seed data.

### 2. Application Setup
1. Copy the entire `birthday_planner` folder.
2. Paste it into your XAMPP installation's `htdocs` directory.
   - Windows: `C:\xampp\htdocs\birthday_planner`
   - macOS: `/Applications/XAMPP/htdocs/birthday_planner`
3. Configure the database connection if necessary:
   - Open `includes/db.php`.
   - Update `$username` and `$password` if you have changed your default XAMPP MySQL credentials.

### 3. Run the App
1. Open your browser.
2. Navigate to `http://localhost/birthday_planner`.
3. Register a new account and start planning birthdays!

---

## Folder Structure
- `/assets`: CSS and JavaScript files.
- `/auth`: Registration, login, and logout logic.
- `/events`: CRUD pages for event management.
- `/includes`: Core files (DB connection, Auth helpers, CSRF protection, layout).
- `/api`: AJAX endpoints.
- `dashboard.php`: Main user interface after login.
- `index.php`: Landing page.
- `database.sql`: SQL script to initialize the database.
