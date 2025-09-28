# Extendable Order and Payment Management API

## Project Overview
This is a Laravel 12 based API for managing orders and payments. It focuses on clean code principles, extensibility, and RESTful API design. The system allows adding new payment gateways with minimal code changes using the **Strategy Pattern**.

---

## Features

### Order Management
- Create, update, delete, and view orders.
- Manage order products with subtotal and total calculation.
- Orders cannot be deleted if they have associated payments.
- Supports filtering orders by status (pending, confirmed, cancelled).
- Pagination for order listing.

### Payment Management
- Process payments for confirmed orders only.
- Supports multiple payment methods (credit_card, paypal, etc.).
- Payments are extensible using a Strategy Pattern for gateways.
- View payment details per order or all payments.

### Authentication
- JWT-based authentication.
- Endpoints for user registration and login.

### Validation
- All API inputs are validated with meaningful error messages.


composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
Set up your database in the .env file
php artisan serve
php artisan migrate or php artisan migrate --seed (to seed initial data)
php artisan test (to run tests)


### API Endpoints

- **User Authentication**
  - `POST /api/auth/register` - Register a new user.
  - `POST /api/auth/login` - Login and receive a JWT token.
  - `POST /api/logout` - Logout the user.
  - `POST /api/refresh` - refresh the token.
  - `GET /api/me` - Get authenticated user details.

- **Order Management**
  - `POST /api/orders` - Create a new order.
  - `GET /api/orders` - List all orders with pagination and filtering.
  - `GET /api/orders/{uuid}` - View a specific order.
  - `PUT /api/orders/{uuid}` - Update an existing order or update state.
  - `DELETE /api/orders/{uuid}` - Delete an order (if no payments exist).

- **Payment Management**
  - `POST /api/orders/{uuid}/payments` - Process a payment for an order.
  - `GET /api/orders/{uuid}/payments` - List payments for a specific order.
  - `GET /api/payments` - List all payments with pagination.

### Extending Payment Gateways
To add a new payment gateway, create a new class implementing the `PaymentGatewayInterface` and register it in the `PaymentGatewayFactory`. This allows adding new gateways without modifying existing code.


### Testing
- Unit and feature tests are included.
- Run tests using `php artisan test`.


### Coding Standards
- PSR-12 coding standards.
- Meaningful variable and method names.
- SOLID principles applied.


## API Testing

You can test all API endpoints using Postman.  
Import this collection into Postman:

[Open Postman Collection](https://red-flare-330734.postman.co/workspace/cee3b4f5-01b3-457a-99b1-5508d2860182/collection/22134675-9a05143f-c643-44f0-afc2-5e9e29b80863?action=share&source=copy-link&creator=22134675)