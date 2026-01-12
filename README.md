# Sewa Baju Adat & Pesta (Rental System)

A complete, native PHP rental management system designed for clothing rental businesses (wedding attire, costumes, formal wear). Optimized for the Indonesian market with Rupiah formatting and local content.

## 🚀 Features

### Front-End (Public)
- **Responsive Design**: Built with Bootstrap 5, looks great on mobile and desktop.
- **Product Browsing**: Filter by category (Wedding, Costume, Formal) and view details.
- **Shopping Cart**: Add items, manage quantities, and view rental summary.
- **Checkout Process**:
    - Select rental dates (Start - End).
    - Choose delivery method (Pickup or Delivery).
    - Input delivery address (if applicable).
    - Dynamic total calculation based on days rented.
- **User Dashboard**:
    - **Order History**: View all past and current rentals.
    - **Order Details**: See itemized lists and status.
    - **Payment Proof**: Upload payment proof for unpaid orders.
- **Authentication**: secure Login and Registration system.

### Back-End (Admin)
- **Dashboard**: Overview of key metrics.
- **Manage Inventory (Clothes)**:
    - Add, Edit, Delete products.
    - Upload product images.
    - Manage stock and pricing.
- **Manage Categories**: Create and organize product categories.
- **Rental Management**: View incoming orders, update status (Confirmed, Ongoing, Returned, Cancelled).
- **Payment Verification**:
    - View uploaded payment proofs.
    - Verify or Reject payments.
- **Store Settings**:
    - Update store name, WhatsApp contact, address, and Google Maps link.
    - Edit Terms of Service (TOC).

## 🛠️ Technology Stack
- **Languages**: PHP (Native), HTML5, JavaScript.
- **Styling**: Bootstrap 5, Custom CSS.
- **Database**: MySQL / MariaDB.
- **Icons**: Bootstrap Icons.

## ⚙️ Installation & Setup

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/your-username/your-repo-name.git
    cd your-repo-name
    ```

2.  **Move to Server Directory**
    - Copy the project folder to your web server's root directory (e.g., `C:\xampp\htdocs\website`).

3.  **Database Setup**
    - Create a new MySQL database named `cloth-website`.
    - Import `sql/lastest-schema.sql` to create the structure.
    - **Important**: Import `sql/update.sql` to seed the database with Indonesian categories and products.

4.  **Configure Database Connection**
    - Open `inc/config.php`.
    - Update the database credentials if necessary:
      ```php
      define('DB_HOST', 'localhost');
      define('DB_USER', 'root');
      define('DB_PASS', '');
      define('DB_NAME', 'cloth-website');
      ```
    - Update `BASE_URL` to match your local path:
      ```php
      define('BASE_URL', 'http://localhost/website/public');
      ```

5.  **Create Admin User**
    - Register a new account via the registration page (`/public/register.php`).
    - Go to your database (phpMyAdmin) > `users` table.
    - Find your user and change the `role` from `user` to `admin`.

6.  **Run the Application**
    - Open your browser and navigate to: `http://localhost/website/public/`

## 📂 Folder Structure
- `admin/` - Admin dashboard and management scripts.
- `inc/` - Shared includes (Config, DB connection, Header, Footer, Functions).
- `public/` - Public-facing pages (Home, Browse, Cart, Checkout, etc.) and `uploads/` folder.
- `sql/` - Database schemas and update scripts.

## 📝 License
This project is open-source and available for educational purposes.
