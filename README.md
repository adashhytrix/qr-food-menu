# QR Food Menu

QR Food Menu is a multi-restaurant QR menu and ordering platform built with Laravel 12. It includes public digital menus, table-based ordering, restaurant administration, staff tools, subscriptions, payments, reports, and super-admin management.

## Features

### Restaurant owners

- Restaurant registration and owner login
- Dashboard with orders, sales, open orders, and product totals
- Category and product management
- Table management with unique QR links
- Staff account management
- Kitchen and order status management
- Counter and UPI payment handling
- Restaurant profile and UPI settings
- Subscription plan feature access
- Reports and payments views

### Staff

- Manager, kitchen, and waiter roles
- Staff-specific login and dashboard
- Kitchen display for order preparation
- Floor service for table orders
- Create waiter orders and serve ready orders

### Customers

- Public restaurant menu
- QR menu for a specific table
- Product category browsing
- Shopping cart
- Counter-payment or UPI checkout
- Order confirmation and UPI reference submission

### Super admin

- Restaurant monitoring
- Subscription and plan management
- Subscription payment tracking
- Revenue overview

## Requirements

- PHP 8.2 or newer
- PDO SQLite support, or another Laravel-supported database
- Composer
- Node.js and npm

## Local setup

```sh
composer run setup
php artisan storage:link
php artisan serve
```

For a complete demo database, run migrations and seeders:

```sh
php artisan migrate:fresh --seed
```

For the demo and seeders without resetting existing data:

```sh
php artisan db:seed --class=Database\Seeders\PlanSeeder
php artisan db:seed --class=Database\Seeders\UserSeeder
php artisan db:seed --class=Database\Seeders\BalaJiDemoSeeder
```

Configure database, mail, and deployment values in `.env`. Set `APP_DEBUG=false` outside local development.

## Demo accounts

### Demo restaurant owner

- URL: `http://127.0.0.1:8000/restaurant/login`
- Email: `owner@example.com`
- Password: `Owner@123`
- Restaurant: `Demo Restaurant`

### Demo staff

- URL: `http://127.0.0.1:8000/staff/login`
- Password: `Staff@123`

| Role | Email |
| --- | --- |
| Manager | `manager@example.com` |
| Kitchen | `kitchen@example.com` |

The Demo Restaurant includes 2 categories, 6 products, 2 staff accounts, 5 tables, and a Free trial subscription.

### Super admin

- URL: `http://127.0.0.1:8000/super-admin/login`
- Email: `superadmin@example.com`
- Password: `ChangeMe@123`

### Admin account

- Email: `admin@example.com`
- Password: `Admin@123`

## Main routes

- Owner registration: `/restaurant/register`
- Owner login: `/restaurant/login`
- Owner dashboard: `/admin/dashboard`
- Categories: `/admin/categories`
- Products: `/admin/products`
- Tables and QR codes: `/admin/tables`
- Staff management: `/admin/staff`
- Orders: `/admin/orders`
- Payments: `/admin/payments`
- Public menu: `/menu/demo-restaurant`
- Table menu: `/menu/demo-restaurant/table/{qr-token}`
- Staff login: `/staff/login`
- Staff dashboard: `/staff/dashboard`
- Super admin: `/super-admin/dashboard`

## Demo video

A recorded client walkthrough is available at:

- `public/demo-videos/client-demo.webm`

Create or refresh the recording:

```sh
npx playwright install chromium
npm run demo:video
```

The recording script covers owner login, dashboard, categories, products, staff, tables, the public QR menu, cart checkout, order confirmation, and staff login.

## Testing

Run the complete Laravel test suite:

```sh
php artisan test
```

Run a focused owner dashboard test:

```sh
php artisan test --filter=owner_dashboard_uses_only_their_restaurants_data
```
## Project Screenshots

### Login Page
<<<<<<< HEAD
![Login](screenshots/admin_login.png)
=======
/screenshots/admin_login.png
>>>>>>> d8c01452926df47c922295e134398662f909b5f7

### Admin Dashboard
![Dashboard](screenshots/admin_dashboard.png)

### User Management
![Users](screenshots/staff_list.png)

<<<<<<< HEAD
### Categories Management
![Roles](screenshots/categories_list.png)
### Product Management
![Roles](screenshots/product_list.png)
=======
### Role Management
![Roles](screenshots/roles.png)
>>>>>>> d8c01452926df47c922295e134398662f909b5f7
