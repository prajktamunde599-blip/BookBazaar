# BookBazaar – Online Bookstore

BookBazaar is a web-based online bookstore developed to make browsing and purchasing books easier. Users can explore available books, view book details, browse categories, and manage their shopping cart.

## Features

- Browse available books.
- Explore books by category.
- View book details and prices.
- Add books to the shopping cart.
- Manage cart items.
- Proceed through the checkout process.
- Contact and About pages.
- Admin panel for managing bookstore operations.

## Technologies Used

- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Local Development:** XAMPP
- **Version Control:** Git and GitHub

## Project Structure

```text
BookBazaar/
├── CSS/
├── IMG/
├── fonts/
├── database/
│   └── bookbazaar.sql
├── hms/
│   ├── assets/
│   ├── include/
│   │   ├── config.php
│   │   └── config.example.php
│   └── vendor/
├── about.php
├── action.php
├── all-books.php
├── cart.php
├── category.php
├── checkout.php
├── contact.php
├── index.php
├── product.php
├── header.php
├── footer.php
└── README.md
```

## Requirements

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

## Installation and Setup

1. Install and start Apache and MySQL from XAMPP.
2. Clone or download this repository into the XAMPP `htdocs` directory.
3. Create a MySQL database named `bookbazaar`.
4. Import `database/bookbazaar.sql` through phpMyAdmin.
5. Navigate to `hms/include/`.
6. Copy `config.example.php` and rename the copy to `config.php`.
7. Update the database credentials and port in `config.php` according to your local MySQL configuration.
8. Open the project in your browser:

```text
http://localhost/BookBazaar/
```

## Database Configuration

The project uses PHP's MySQLi extension to connect to the database.

Update the following values in `hms/include/config.php`:

- Database host
- Database username
- Database password
- Database name
- Database port

**Security note:** The actual `config.php` file is excluded from version control. Never publish private database credentials.

## Future Improvements

- User authentication and profile management.
- Online payment gateway integration.
- Order tracking.
- Responsive UI improvements.

## Author

Developed as an academic web development project.

## License

This project is available for educational and learning purposes.

## Homepage Preview

![BookBazaar Homepage](screenshots/homepage.png)