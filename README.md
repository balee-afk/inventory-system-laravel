# Inventory System (Laravel 11 + Bootstrap 5)

A professional Inventory Management System built with **Laravel 11** and **Bootstrap 5**, featuring a modern admin dashboard, secure authentication, and comprehensive stock management.

![Inventory System Dashboard](public/screenshot.png) 
*(Note: Add a screenshot here after setup)*

## 🚀 Features

### 📦 Product Management
-   **CRUD Operations**: Create, Read, Update, Delete products.
-   **Stock Tracking**: Real-time stock levels with **Low Stock** and **Out of Stock** badges.
-   **Categories & Units**: Easy-to-use dropdowns for standardized data entry.

### 🚚 Supplier Management
-   **Supplier Database**: Manage contact details (Phone, Email, Address, Contact Person).
-   **Integration**: Link products to suppliers (future feature ready).

### 🔄 Transaction Management (Stock IN/OUT)
-   **Stock IN**: Record incoming stock (Purchases) -> Automatically increases product stock.
-   **Stock OUT**: Record outgoing stock (Sales/Usage) -> Automatically decreases product stock.
-   **Validation**: Prevents selling more stock than available.
-   **History**: View full transaction history with date filters.

### 📊 Dashboard & Reporting
-   **Key Metrics**: Total Products, Total Stock Value (Rp), Total Suppliers, Low Stock Alerts.
-   **Visuals**: Color-coded cards and tables for quick insights.
-   **Recent Activity**: Widget showing the latest 5 transactions.

### 🔐 Authentication & Security
-   **Secure Login/Register**: Built with Laravel Breeze.
-   **Profile Management**: Update name, email, and password.

---

## 🛠️ Tech Stack

-   **Backend**: Laravel 11.x
-   **Frontend**: Blade Templates, Bootstrap 5.3, FontAwesome 6
-   **Database**: SQLite (Default) / MySQL (Compatible)

---

## ⚙️ Installation

Follow these steps to set up the project locally:

### 1. Clone the Repository
```bash
git clone https://github.com/balee-afk/inventory-system-laravel.git
cd inventory-system-laravel
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
Copy the example environment file and generate the app key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
Run migrations and seed the database with sample data (Admin User, Products, Suppliers, Transactions):
```bash
php artisan migrate:fresh --seed
```

### 5. Run the Application
Start the local development server:
```bash
php artisan serve
```
Access the app at: `http://127.0.0.1:8000`

---

## 👤 Default Login Credentials

After seeding, use the following account to log in:

-   **Email**: `admin@admin.com`
-   **Password**: `password`

---

## 🤝 Contributing

1.  Fork the repository.
2.  Create a new branch (`git checkout -b feature/your-feature`).
3.  Commit your changes (`git commit -m 'Add some feature'`).
4.  Push to the branch (`git push origin feature/your-feature`).
5.  Open a Pull Request.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
