# BookBazaar – Online Bookstore

BookBazaar is a web-based online bookstore developed to make browsing and purchasing books easier. It provides users with an organised platform to explore books, view product details, browse categories, and manage their shopping carts.

The project also includes an admin panel for managing bookstore operations.

## Features

### User Features
- Browse available books.
- Explore books by category.
- View book details and prices.
- Add books to the shopping cart.
- Manage cart items.
- Proceed through the checkout process.
- Access About Us and Contact Us pages.
- User login and registration.

### Admin Features
- Access the admin panel.
- Manage book categories.
- Manage product records.
- Manage bookstore information.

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
├── screenshots/
│   ├── homepage.jpg
│   ├── about_us.jpg
│   ├── contact_us.jpg
│   ├── login.png
│   ├── registration.png
│   ├── categorypage.jpg
│   ├── categoryRecord.jpg
│   ├── products.jpg
│   ├── product_details.jpg
│   ├── productRecord.jpg
│   ├── cart.jpg
│   ├── cartlist.jpg
│   ├── checkoutPage.jpg
│   └── adminPanel.jpg
├── hms/
│   ├── assets/
│   ├── include/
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

1. Install XAMPP on your computer.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Clone this repository into the XAMPP `htdocs` directory.

   ```bash
   git clone https://github.com/prajktamunde599-blip/BookBazaar.git
   ```

4. Create a MySQL database named `bookbazaar`.
5. Import `database/bookbazaar.sql` using phpMyAdmin.
6. Navigate to `hms/include/`.
7. Copy `config.example.php` and rename the copy to `config.php`.
8. Update the database host, username, password, database name, and port according to your local MySQL configuration.
9. Open the following URL in your browser:

   ```text
   http://localhost/BookBazaar/
   ```

## Database Configuration

The project uses PHP MySQLi to connect to the MySQL database.

Update the following settings in `hms/include/config.php`:

- Database host
- Database username
- Database password
- Database name
- Database port

**Security Note:** The actual `config.php` file is excluded from version control. Use the example configuration file and enter your own local database credentials. Never publish private credentials.

## Screenshots

### 1. Homepage

![Homepage](screenshots/homepage.jpg)

### 2. About Us and Contact Us

![About Us](screenshots/about_us.jpg)

![Contact Us](screenshots/contact_us.jpg)

### 3. Login and Registration

![Login](screenshots/login.png)

![Registration](screenshots/registration.png)

### 4. Categories

![Category Page](screenshots/categorypage.jpg)

![Category Records](screenshots/categoryRecord.jpg)

### 5. Products

![Products](screenshots/products.jpg)

![Product Details](screenshots/product_details.jpg)

![Product Records](screenshots/productRecord.jpg)

### 6. Shopping Cart and Checkout

![Cart](screenshots/cart.jpg)

![Cart List](screenshots/cartlist.jpg)

![Checkout](screenshots/checkoutPage.jpg)

### 7. Admin Panel

![Admin Panel](screenshots/adminPanel.jpg)

## Future Improvements

- User profile management.
- Online payment gateway integration.
- Order tracking.
- Improved responsive user interface.
- Enhanced security and input validation.

## Author

Developed as an academic web development project.

## License

This project is intended for educational and learning purposes. No formal open-source license has been specified.
