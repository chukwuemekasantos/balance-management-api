# Laravel Balance Management API

A **Laravel REST API** to manage user balances and transactional operations, including creating transactions and fetching balances.  
Built with **concurrency control and locking** to prevent double-spending.

---

## Features

- User authentication with **Laravel Sanctum**
- Create **credit/debit transactions**
- Retrieve **current user balance**
- View **transaction history**
- **Concurrency-safe** balance updates with row-level locking
- API-ready for **mobile and web clients**
- Comprehensive **feature and unit tests**

## Getting Started

### Requirements

- PHP >= 8.4
- Laravel >= 12
- MySQL or compatible database
- Composer

### Installation

```bash
# Clone the repository
git clone https://github.com/chukwuemekasantos/balance-management-api.git
cd laravel-balance-api

# Install dependencies
composer install

# Copy and configure environment variables
cp .env.example .env
php artisan key:generate

# Set up the database
php artisan migrate

# Run tests
php artisan test

# Start server
php artisan serve


## API Endpoints

### Authentication

| Method | Endpoint             | Description             |
|--------|--------------------|-------------------------|
| POST   | /api/generate-token | Generate access token   |

### Balance & Transactions

| Method | Endpoint             | Description                   |
|--------|--------------------|-------------------------------|
| GET    | /api/balance        | Get current user balance      |
| POST   | /api/transactions   | Create a new transaction      |
| GET    | /api/transactions   | Get transaction history       |

