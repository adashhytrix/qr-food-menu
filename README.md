# QR Food Menu

A multi-restaurant ordering and management application built with Laravel 12. Restaurant owners manage their own menus and orders; customers browse a public menu and place orders using a restaurant or table QR link.

## Requirements

- PHP 8.2 or newer with PDO SQLite enabled (or configure another supported Laravel database)
- Composer
- Node.js and npm

## Local setup

```sh
composer run setup
php artisan storage:link
php artisan serve
```

The setup script installs dependencies, creates `.env` and the application key when needed, creates the default SQLite database, runs migrations, seeds the subscription plans, and builds the frontend assets. It does not create demo restaurant or administrator accounts.

Register a restaurant at `/restaurant/register`. Owners are sent to the restaurant admin workspace at `/admin`. Configure mail, database, and other deployment-specific values in `.env`; set `APP_DEBUG=false` outside local development.

## Main areas

- Public menus: `/menu/{restaurant-slug}` and `/menu/{restaurant-slug}/table/{qr-token}`
- Restaurant owner workspace: `/admin`
- Staff workspace: `/staff/login`
- Platform administration: `/super-admin/login`

Order payments support counter payment and restaurant-configured UPI. Customers can submit a UPI transaction reference for staff verification; staff must verify the transfer in the restaurant's bank or UPI app before approving it. This is a manual flow and does not integrate an automatic payment gateway.

## Tests

```sh
php artisan test
```
