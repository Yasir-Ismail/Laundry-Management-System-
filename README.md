# Freshfold Laundry Management System

Freshfold is a comprehensive web-based Laundry Management System designed utilizing a strict MVC-like architecture. Built with Vanilla PHP and MySQL, it aims to streamline operations for laundry businesses by managing customers, services, orders, and payments efficiently.

## 🚀 Features

* **Customer Portal**: Easy-to-use interface for customers to book laundry services.
* **Admin Dashboard**: Secure backend for staff to manage day-to-day operations.
* **Order Tracking**: Track laundry through various stages (Received -> Washing -> Ironing -> Ready -> Delivered).
* **Service Management**: Dynamic catalog of laundry services and pricing.
* **Payment Tracking**: Record and monitor payment statuses for all orders.

## 🛠️ Tech Stack

* **Backend**: Vanilla PHP (8.x+)
* **Database**: MySQL (using PDO for secure data access)
* **Frontend**: HTML5, CSS3 (Custom Neumorphism with Sky Blue palette), Bootstrap 5

## 📂 Project Structure
* `/admin` - Administrative dashboard and logic.
* `/assets` - Static CSS, JS, and image files.
* `/config` - System configuration files and abstract mapping dictionaries.
* `/database` - SQL schemas and database migrations.
* `/partials` - Reusable UI components (headers, footers, navbars).

## ⚙️ Setup & Installation

1. Clone the repository to your local server environment (e.g., XAMPP, public_html).
2. Create a new MySQL database named `freshfold_laundry`.
3. Import the database schema from `database/schema.sql` (once generated).
4. Update `config/db.php` with your local database credentials.
5. Access the application via your web browser.