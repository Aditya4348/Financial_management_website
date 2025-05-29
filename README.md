# 💰 Financial Management Web Application

This is a web-based **Financial Management System** built using the Laravel framework. The application helps users manage their finances efficiently, securely, and in a structured way.

## 🚀 Features

- 🔐 **User Authentication**  
  Secure login and registration system.

- 🛡️ **Role-Based Access Control**  
  Middleware to restrict access based on user roles (e.g., admin, user).

- 💸 **Transaction Management**  
  - Add, update, delete income and expense transactions  
  - View detailed transaction history

- 👥 **User Management (Admin only)**  
  Admin can manage users, including adding, editing, and deleting accounts.

- 📊 **Dashboard Summary**  
  Displays total income, expenses, and current balance in real-time.

## 🛠️ Built With

- [Laravel](https://laravel.com/) - PHP web framework
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
- [MySQL](https://www.mysql.com/) - Database

## ⚙️ Installation

Follow the steps below to set up and run this project locally:

```bash
# 1. Clone the repository
git clone https://github.com/your-username/your-repo-name.git

# 2. Navigate to the project directory
cd your-repo-name

# 3. Install PHP dependencies
composer install

# 4. Install frontend dependencies
npm install && npm run dev

# 5. Copy .env file and generate application key
cp .env.example .env
php artisan key:generate

# 6. Configure your database in .env file, then run migrations
php artisan migrate --seed

# 7. Start the local development server
php artisan serve
