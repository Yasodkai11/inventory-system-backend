# 📦 Smart Inventory & Sales Management System - Backend

A RESTful API built with Laravel for managing inventory, products, sales, and user authentication.

## 🚀 Features

- ✅ User Authentication (Login/Register/Logout)
- ✅ Role-based Access Control (Admin/Staff)
- ✅ Product Management (CRUD)
- ✅ Category Management (CRUD)
- ✅ Sales Management with Auto Stock Reduction
- ✅ Low Stock Alerts
- ✅ Dashboard Statistics
- ✅ Invoice Generation

## 🛠️ Tech Stack

- **Framework:** Laravel 11.x
- **Database:** MySQL
- **Authentication:** Laravel Sanctum (Token-based)
- **API:** RESTful API

## 📋 Prerequisites

- PHP >= 8.2
- Composer
- MySQL
- Node.js & npm (for frontend)

## ⚙️ Installation

### 1. Clone the repository
```bash
git clone https://github.com/YOUR_USERNAME/inventory-backend.git
cd inventory-backend
```

### 2. Install dependencies
```bash
composer install
```

### 3. Configure environment
```bash
cp .env.example .env
```

Edit `.env` and set your database credentials:
```env
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate application key
```bash
php artisan key:generate
```

### 5. Run migrations and seeders
```bash
php artisan migrate --seed
```

### 6. Start the development server
```bash
php artisan serve
```

The API will be available at: `http://localhost:8000`

## 🔐 Demo Credentials

**Admin Account:**
- Email: `admin@example.com`
- Password: `password123`

**Staff Account:**
- Email: `staff@example.com`
- Password: `password123`

## 📚 API Documentation

### Authentication Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/login` | User login | ❌ |
| POST | `/api/register` | User registration | ❌ |
| POST | `/api/logout` | User logout | ✅ |
| GET | `/api/user` | Get authenticated user | ✅ |

### Product Endpoints

| Method | Endpoint | Description | Auth Required | Admin Only |
|--------|----------|-------------|---------------|------------|
| GET | `/api/products` | List all products | ✅ | ❌ |
| GET | `/api/products/{id}` | Get product details | ✅ | ❌ |
| POST | `/api/products` | Create product | ✅ | ✅ |
| PUT | `/api/products/{id}` | Update product | ✅ | ✅ |
| DELETE | `/api/products/{id}` | Delete product | ✅ | ✅ |
| GET | `/api/products/low-stock/alert` | Get low stock products | ✅ | ❌ |

### Category Endpoints

| Method | Endpoint | Description | Auth Required | Admin Only |
|--------|----------|-------------|---------------|------------|
| GET | `/api/categories` | List all categories | ✅ | ✅ |
| GET | `/api/categories/{id}` | Get category details | ✅ | ✅ |
| POST | `/api/categories` | Create category | ✅ | ✅ |
| PUT | `/api/categories/{id}` | Update category | ✅ | ✅ |
| DELETE | `/api/categories/{id}` | Delete category | ✅ | ✅ |

### Sale Endpoints

| Method | Endpoint | Description | Auth Required | Admin Only |
|--------|----------|-------------|---------------|------------|
| GET | `/api/sales` | List all sales | ✅ | ❌ |
| GET | `/api/sales/{id}` | Get sale details | ✅ | ❌ |
| POST | `/api/sales` | Create sale | ✅ | ❌ |
| DELETE | `/api/sales/{id}` | Delete sale | ✅ | ✅ |

### Dashboard Endpoints

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/dashboard` | Get dashboard statistics | ✅ |

## 🔑 Authentication

This API uses **Laravel Sanctum** for token-based authentication.

### How to authenticate:

1. **Login** to get a token:
```bash
POST /api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password123"
}
```

2. **Use the token** in subsequent requests:
```bash
GET /api/products
Authorization: Bearer YOUR_TOKEN_HERE
```

## 📁 Project Structure
```
inventory-backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── API/
│   │           ├── AuthController.php
│   │           ├── CategoryController.php
│   │           ├── ProductController.php
│   │           ├── SaleController.php
│   │           └── DashboardController.php
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── Product.php
│       ├── Sale.php
│       └── SaleItem.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
└── .env.example
```

## 🧪 Testing with Postman

Import the API endpoints into Postman:

1. Login to get token
2. Copy the token
3. Use it in Authorization header: `Bearer YOUR_TOKEN`

## 🗃️ Database Schema

### Users Table
- id, name, email, password, role, status

### Categories Table
- id, name, description

### Products Table
- id, name, description, price, quantity, low_stock_threshold, category_id, status

### Sales Table
- id, sale_date, total_amount, user_id

### Sale Items Table
- id, sale_id, product_id, quantity, unit_price, subtotal

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open-source and available under the MIT License.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- Laravel Framework
- Laravel Sanctum
- MySQL Database