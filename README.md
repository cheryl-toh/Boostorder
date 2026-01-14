# BoostOrder

A simple full-stack e-commerce application built with Laravel and Vue.js, featuring user authentication, product browsing, shopping cart functionality, and order management.

## Features

- **User Authentication**: Secure registration and login using Laravel Sanctum
- **Product Catalog**: Browse and view detailed product information
- **Shopping Cart**: Add, remove, and update product quantities
- **Order Management**: Create and track orders with complete order history
- **Checkout Flow**: Streamlined checkout and payment process
- **Responsive Design**: Modern, mobile-friendly UI built with Vue 3

## Tech Stack

### Backend
- **Framework**: Laravel 8
- **Language**: PHP 8.0+
- **Authentication**: Laravel Sanctum
- **Database**: MySQL (configurable)
- **API**: RESTful API design

### Frontend
- **Framework**: Vue 3
- **Build Tool**: Vite
- **State Management**: Pinia
- **Routing**: Vue Router 4
- **HTTP Client**: Axios

## Prerequisites

- PHP >= 8.0
- Composer
- Node.js >= 20.19.0 or >= 22.12.0
- MySQL or PostgreSQL
- npm or yarn

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd BoostOrder
```

### 2. Backend Setup

```bash
cd Backend

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env file
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=boostorder
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run database migrations
php artisan migrate

# (Optional) Seed the database with sample data
php artisan db:seed

# Start the development server
php artisan serve
```

The backend API will be available at `http://localhost:8000`

### 3. Frontend Setup

```bash
cd Frontend

# Install dependencies
npm install

# Configure API endpoint
# Create or update .env file with:
# VITE_API_BASE_URL=http://localhost:8000/api

# Start the development server
npm run dev
```

The frontend application will be available at `http://localhost:5173` (or the port specified by Vite)

## Project Structure

```
BoostOrder/
├── Backend/                 # Laravel backend application
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/ # API controllers
│   │   ├── Models/          # Eloquent models
│   │   ├── Modules/         # Business logic modules
│   │   └── Repositories/    # Data access layer
│   ├── database/
│   │   ├── migrations/      # Database migrations
│   │   ├── seeders/         # Database seeders
│   │   └── factories/       # Model factories
│   ├── routes/
│   │   └── api.php          # API routes
│   └── ...
│
└── Frontend/                # Vue.js frontend application
    ├── src/
    │   ├── assets/          # Static assets (CSS, images)
    │   ├── components/      # Vue components
    │   ├── router/          # Vue Router configuration
    │   ├── services/        # API services
    │   ├── stores/          # Pinia stores
    │   ├── views/           # Page components
    │   │   ├── AuthPage.vue
    │   │   ├── Products.vue
    │   │   ├── Cart.vue
    │   │   ├── CheckoutPage.vue
    │   │   └── Orders.vue
    │   ├── App.vue          # Root component
    │   └── main.js          # Application entry point
    └── ...
```

## 🔌 API Endpoints

### Authentication
- `POST /api/register` - Register a new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user (requires authentication)
- `GET /api/user` - Get authenticated user details

### Products
- `GET /api/product` - Get all products
- `GET /api/product/{id}` - Get product by ID

### Cart
- `GET /api/cart` - Get user's cart
- `POST /api/cart/add` - Add product to cart
- `POST /api/cart/remove` - Remove product from cart
- `POST /api/cart/update-quantity` - Update product quantity

### Orders
- `GET /api/order` - Get user's orders
- `GET /api/order/{orderId}` - Get specific order details
- `POST /api/order/checkout` - Create a new order
- `POST /api/order/{orderId}/pay` - Process order payment

## Security

- All API endpoints (except login/register) are protected with Laravel Sanctum authentication
- Passwords are automatically hashed using bcrypt
- CORS is configured for cross-origin requests
- Input validation is implemented on all endpoints
