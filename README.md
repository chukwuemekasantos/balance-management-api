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

