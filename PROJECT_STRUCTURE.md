# Laravel Project Structure

This project is a standard Laravel backend application, and it has been extended with a booking ticket feature. The folder layout is still organized by function, but now it also includes the new booking flow in the usual Laravel structure.

## Main folders

### app/
Core application logic.

- app/Http/Controllers/
  Contains HTTP controllers. This project now includes a booking controller for handling the ticket form flow.
- app/Models/
  Contains Eloquent models for database tables. In this project, there are models such as Product and Booking.
- app/Providers/
  Service registration and app bootstrapping.

### config/
Application configuration files.

Examples include:
- app.php
- auth.php
- database.php
- session.php
- mail.php
- cache.php
- logging.php

### database/
Database schema and data setup.

- database/migrations/
  Defines tables in the database. This project now includes the bookings table migration.
- database/seeders/
  Used to insert initial data.
- database/factories/
  Used to generate dummy data for testing.

### routes/
Application routes.

- routes/web.php
  Handles URL endpoints. This is where the booking routes are registered:
  - GET /booking
  - POST /booking
  - GET /booking/sukses/{kode}
- routes/console.php
  Console commands.

### resources/
Frontend files and Blade templates.

- resources/views/
  Blade templates. This project now also has booking views in resources/views/booking/.
- resources/js/
  JavaScript files.
- resources/css/
  Stylesheets.

### public/
Public entry folder served by the web server.

This is the publicly accessible folder used by Laravel.

### storage/
Runtime files created by the app.

Used for logs, sessions, cache, and uploaded files.

### bootstrap/
Laravel startup files.

These files bootstrap the app and load service providers.

### tests/
Automated tests.

- tests/Feature/
  Feature-level tests.
- tests/Unit/
  Unit-level tests.

### vendor/
Installed packages from Composer.

This folder contains third-party dependencies and normally should not be edited manually.

## Booking feature structure

The project now includes a booking ticket module in the standard Laravel structure:

- app/Http/Controllers/BookingController.php
  Handles form display, validation, booking save, and success page.
- app/Models/Booking.php
  Model for the bookings table.
- database/migrations/2026_10_02_000001_create_bookings_table.php
  Creates the bookings table with fields for booking data.
- resources/views/booking/create.blade.php
  Form page for booking tickets.
- resources/views/booking/success.blade.php
  Confirmation page after booking is created.
- resources/views/booking/layout.blade.php
  Shared Blade layout for booking pages.

## Root-level files

- artisan
  Laravel command-line tool.
- composer.json
  PHP dependency configuration.
- package.json
  Frontend dependency configuration.
- vite.config.js
  Vite config for frontend assets.
- phpunit.xml
  PHPUnit configuration.
- README.md
  Project documentation.

## Request flow for booking feature

A booking request follows this flow:

1. User opens /booking.
2. Route in routes/web.php calls BookingController@create.
3. Form is displayed from resources/views/booking/create.blade.php.
4. User submits the form.
5. Route POST /booking calls BookingController@store.
6. Controller validates the input.
7. A unique booking code is generated, for example TKT-ABC123.
8. Data is saved into the bookings table.
9. User is redirected to /booking/sukses/{kode}.
10. The success page displays the booking details.

## In short

- app/ = business logic
- routes/ = URL entry points
- database/ = schema and data storage
- resources/ = Blade views and frontend assets
- public/ = web-accessible folder
- config/ = app settings
- tests/ = verification
- booking feature = added inside the normal Laravel structure

This project now combines the standard Laravel architecture with a custom ticket booking feature that matches the MVC pattern.
