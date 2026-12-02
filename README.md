# Library Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: library_db
Main table: books

## Setup
1. Place the project folder in the local web server's document root (for XAMPP, `C:\xampp\htdocs\`).
2. Import database.sql (phpMyAdmin: Import, choose the file, Go). It creates the database, the table and three sample books.
3. Set local credentials and the database name in config.php.
4. Open the local URL below.

## Local URL
http://localhost/library-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Copies must be a whole number, 0 or more.
