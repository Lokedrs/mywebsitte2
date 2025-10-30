# Document Upload and Display Website

This project creates a simple web application for uploading and displaying documents.

## Features

- Document upload form (HTML/CSS)
- Backend processing with PHP to handle file uploads and database storage
- Display of uploaded documents
- Database integration using phpMyAdmin (MySQL)

## Setup Instructions

1.  **Web Server:** Ensure you have a web server with PHP support (e.g., Apache, Nginx with PHP-FPM).
2.  **Database:**
    -   Create a database in phpMyAdmin (e.g., `document_upload`).
    -   Execute the provided SQL query to create the `documents` table.
3.  **Project Files:**
    -   Place all project files (`index.html`, `style.css`, `script.js`, `upload.php`, `display.php`, `db_connect.php`) in your web server's document root.
4.  **Database Connection:**
    -   Update `db_connect.php` with your database credentials.

## Usage

-   Open `index.html` in your web browser to access the upload form.
-   Uploaded documents will be listed on the display page.
