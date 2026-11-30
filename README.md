# StockWise – Inventory Management System

StockWise is a web-based Inventory Management System developed as an academic group project. It helps users organize products, manage categories, monitor stock levels, record inventory transactions, and generate inventory reports.

## Features

- **Dashboard** – Displays inventory summaries and stock alerts.
- **Inventory Management** – Add, view, edit, delete, and search products.
- **Category Management** – Organize products into categories.
- **Stock Transactions** – Record stock-in and stock-out transactions.
- **Stock Monitoring** – Monitor available quantities and identify low-stock and out-of-stock products.
- **Reports** – View inventory summaries and stock information.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

## Requirements

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

## Installation Guide

1. Download or clone this repository into your XAMPP `htdocs` folder.

2. Start **Apache** and **MySQL** using the XAMPP Control Panel.

3. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

4. Create a database named:

   `stockwise_db`

5. Select the database and import the SQL file:

   `database/stockwise_db.sql`

6. Open the project's `config` folder.

7. Copy `database.example.php` and rename the copy to:

   `database.php`

8. Check the database settings in `config/database.php`. Update them if your local MySQL configuration is different.

9. Open StockWise in your browser:

   `http://localhost/StockWise/`

## Default Database Configuration

The sample configuration uses:

- Host: `localhost`
- Username: `root`
- Password: Empty
- Database: `stockwise_db`
- Port: `3307`

Change these settings if your local XAMPP configuration uses different credentials or a different MySQL port.

## Project Structure

```text
StockWise/
├── actions/
├── assets/
│   ├── css/
│   └── js/
├── config/
│   ├── database.php
│   └── database.php
├── database/
│   └── stockwise_db.sql
├── categories.php
├── dashboard.php
├── edit-category.php
├── edit-item.php
├── index.php
├── inventory.php
├── reports.php
├── transactions.php
└── README.md
```

## Academic Project

Developed by **Group 4** as an academic Inventory Management System project.
