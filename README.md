# Sagar Damor's Portfolio 🚀

A modern, dynamic, and database-driven personal portfolio built with PHP and MySQL.

## Features
- **Modern UI**: Dark mode friendly, glassmorphic design, and fully responsive.
- **Admin Panel**: Secure dashboard to manage all content including projects, articles, and skills.
- **Project Management**: CRUD operations for projects with image upload support.
- **Blog System**: Full article management system with drafting capabilities.
- **Timeline/Updates**: Showcase your career milestones dynamically.
- **Contact System**: Capture and manage messages directly from the admin panel.
- **Resume Management**: Upload and update your resume PDF easily.

## Tech Stack
- **Frontend**: Vanilla CSS, HTML5, JavaScript (Modern ES6+)
- **Backend**: PHP (PDO for secure DB interactions)
- **Database**: MySQL

## Setup Instructions
1. **Database Setup**:
   - Create a database named `protfolio_db`.
   - Import the `database.sql` file into your database.
2. **Configuration**:
   - Update `includes/db.php` with your database credentials (username, password).
3. **Directory Permissions**:
   - Ensure the `uploads/` directory is writable for file uploads.
4. **Admin Access**:
   - URL: `yourdomain.com/admin/login.php`
   - Default Username: `admin`
   - Default Password: `password` (Please change this immediately in the database or admin panel).

## Project Structure
- `admin/`: All administrative pages and logic.
- `assets/`: CSS, JS, and image assets.
- `includes/`: Shared logic, database connection, and templates.
- `uploads/`: Dynamic content like resume PDFs and project images.
- `index.php`, `about.php`, `projects.php`, `blog.php`, `contact.php`: Main public pages.

Developed with ❤️ by Antigravity
