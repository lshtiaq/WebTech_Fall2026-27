# Web Technologies – Fall 2026-27

A collection of coursework, lab tasks, practical implementations, and personal projects developed for the **Web Technologies** course during Fall 2026-27.

## Overview

This repository contains hands-on exercises and implementations covering fundamental and intermediate web development concepts. It includes frontend development, PHP-based server-side programming, database integration, user authentication, and AJAX functionality.

## Technologies Used

- **HTML5** – Web page structure and forms
- **CSS3** – Styling and page layouts
- **JavaScript** – Client-side scripting and form interactions
- **PHP** – Server-side programming and form processing
- **MySQL** – Database management
- **AJAX** – Asynchronous communication between client and server
- **XAMPP** – Local development environment

## Repository Contents

The repository is organized into coursework and project directories.

### `Mid/`

Contains earlier coursework and personal practice, including:

- HTML-based personal portfolio exercises
- Basic web page development
- HTML structure and navigation practice

### `Final/`

Contains later coursework and practical implementations, including:

- HTML, CSS, and JavaScript exercises
- PHP form processing and validation
- User registration and login system
- Session-based authentication
- Remember Me functionality
- MySQL database integration
- AJAX-based username availability checking
- File upload validation and handling

## Key Implementations

### User Registration and Login System

A PHP and MySQL-based authentication system with:

- User registration with input validation
- Username and email uniqueness checking
- Password hashing using PHP's `password_hash()`
- Login authentication using `password_verify()`
- Session management
- Remember Me functionality
- Protected dashboard and logout functionality

### AJAX Username Validation

AJAX is used to check username availability without reloading the registration page.

### File Upload Handling

The registration implementation supports optional file uploads with server-side validation, including file size and MIME type checks.

## Development Environment

The PHP and MySQL implementations are designed to run locally using **XAMPP**.

### Requirements

- XAMPP
- PHP
- MySQL
- Web browser

### Run Locally

1. Clone the repository:

   ```bash
   git clone https://github.com/lshtiaq/WebTech_Fall2026-27.git
   ```

2. Move the repository folder into XAMPP's `htdocs` directory.

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

4. Configure the database connection in the relevant `Model/db.php` file.

5. Import or create the required database and tables in phpMyAdmin.

6. Open the relevant project directory through:

   ```text
   http://localhost/WebTech_Fall2026-27/
   ```

   Navigate to the required coursework or implementation folder.

## Learning Objectives

Through these implementations, the repository demonstrates practical experience with:

- Structuring web pages using HTML
- Styling interfaces using CSS
- Handling user interactions with JavaScript
- Processing forms using PHP
- Connecting PHP applications with MySQL
- Implementing authentication and session management
- Performing asynchronous requests using AJAX
- Validating and handling uploaded files

## Author

**Ishtiaq Ahmed**  
Computer Science and Engineering  
American International University-Bangladesh (AIUB)

---

*Academic coursework and practical implementations for Web Technologies – Fall 2026-27.*
