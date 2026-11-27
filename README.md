🧺 Sistem Laundry

A web-based laundry management system built with Laravel 9 to help manage daily laundry operations, including service packages, customers, transactions, payment statuses, and laundry processing.

✨ Features
1. Authentication & Authorization
User login and logout.
Role-based access control.
Separate dashboards for Admin and Cashier.
Profile management.
2. Admin Dashboard
View total laundry packages.
View total registered customers.
View total transactions.
Monitor total revenue from paid transactions.
View the five latest transactions.
Manage laundry packages (Create, Read, Update, Delete).
3. Cashier Dashboard
View total registered customers.
Monitor laundry orders in progress.
Monitor completed laundry orders.
Track unpaid transactions.
View the five latest transactions.
4. Customer Management
Add new customers.
View customer information.
Update customer information.
Delete customer records.
5. Transaction Management
Create laundry transactions.
Manage transaction records.
Monitor laundry processing status.
Track payment status.
6. Laundry Status

The system supports laundry processing statuses:

proses – Laundry is being processed.
selesai – Laundry is completed.
7. Payment Status
belum lunas – Payment has not been completed.
lunas – Payment has been completed.
🛠️ Tech Stack
Technology	Description
PHP 8.0.2+	Backend programming language
Laravel 9	PHP framework
MySQL	Database
Tailwind CSS 3	CSS framework
Alpine.js	JavaScript framework
Vite	Frontend build tool
Laravel Breeze	Authentication scaffolding
Laravel Sanctum	Authentication support
📋 Requirements

Before installing this project, make sure you have:

PHP >= 8.0.2
Composer
MySQL
Node.js and npm
Git
🚀 Installation

Follow these steps to run the project locally.

1. Clone Repository
bash
git clone https://github.com/Nillo501/sistem_laundry.git

2. Navigate to Project Directory
bash
cd sistem_laundry

3. Install PHP Dependencies
bash
composer install

4. Install JavaScript Dependencies
bash
npm install

5. Configure Environment

Copy the example environment file:

bash
cp .env.example .env


For Windows:

bash
copy .env.example .env

6. Generate Application Key
bash
php artisan key:generate

7. Configure Database

Open the .env file and configure your database credentials:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=


Create a MySQL database named laundry_db before proceeding.

8. Run Database Migrations
bash
php artisan migrate


If the project provides database seeders, you can also run:

bash
php artisan db:seed

9. Build Frontend Assets

For development:

bash
npm run dev


Or build production assets:

bash
npm run build

10. Run Laravel Development Server
bash
php artisan serve


Open the application in your browser:

text
http://127.0.0.1:8000

👥 User Roles

The application provides two main user roles:

Role	Permissions
Admin	Manage laundry packages, customers, transactions, and view the admin dashboard
Cashier	Manage customers and transactions, and view the cashier dashboard
📁 Project Structure
text
sistem_laundry/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── web.php
│   └── auth.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md

🔐 Access Control

The application uses Laravel middleware to protect authenticated routes and restrict access based on user roles.

Guest users can access the login page.
Authenticated users are redirected to dashboards according to their roles.
Admin-only routes are protected by the role:admin middleware.
Cashier-only routes are protected by the role:kasir middleware.
Customer and transaction management routes are accessible to both Admin and Cashier.
🧪 Testing

Run the application's automated tests using:

bash
php artisan test

📌 Project Information
Project Name: Sistem Laundry
Repository: Nillo501/sistem_laundry
Framework: Laravel 9
Language: PHP
Database: MySQL
🤝 Contributing

Contributions, suggestions, and improvements are welcome.

Fork this repository.
Create a new branch.
Commit your changes.
Push your branch.
Submit a Pull Request.
📄 License

Please refer to the repository for licensing information.

Made with ❤️ using Laravel.
