# Kalosa Digital Agency Website - Installation Guide

This document provides instructions on how to set up the Kalosa Digital Agency website project independently.

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL Database

## Installation Steps

1.  **Clone or Create Project**
    If you haven't already, you can create a new Laravel project and override it with the provided files.
    ```bash
    composer create-project laravel/laravel kalosa
    cd kalosa
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Configuration**
    Copy the `.env.example` file to `.env` and configure your database settings.
    ```bash
    cp .env.example .env
    ```
    Edit `.env`:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=kalosa
    DB_USERNAME=root
    DB_PASSWORD=
    
    APP_NAME="Kalosa Digital Agency"
    APP_URL=http://kalosa.test
    ```

4.  **Generate App Key**
    ```bash
    php artisan key:generate
    ```

5.  **Run Migrations**
    Create the database tables.
    ```bash
    php artisan migrate
    ```

6.  **Storage Link**
    Link the public storage to access uploaded images.
    ```bash
    php artisan storage:link
    ```

7.  **Build Assets**
    Compile the CSS and JS assets.
    ```bash
    npm run build
    ```

8.  **Serve**
    Run the development server.
    ```bash
    php artisan serve
    ```
    Visit `http://localhost:8000` in your browser.

## Admin Access

To access the admin panel, you will need to register a user.
1.  Go to `http://localhost:8000/register` (Standard Laravel Breeze route - ensure Breeze is installed).
2.  Register a new account.
3.  Access the admin dashboard at `http://localhost:8000/admin/dashboard`.

*Note: Since we manually created the logic, if you want full Breeze authentication features (login/register pages), run `composer require laravel/breeze --dev` followed by `php artisan breeze:install` inside the project folder, then re-run migrations.*

## Folder Structure

-   `app/Models`: Eloquent models (Service, Project, Blog, etc.)
-   `app/Http/Controllers`: Backend logic (Public and Admin controllers)
-   `resources/views`: Blade templates
    -   `layouts`: Main app and admin layouts
    -   `pages`: Public pages (About, Services, etc.)
    -   `admin`: Admin dashboard and CRUD views
-   `database/migrations`: Database schema definitions

## Features

-   **Public Side**: Modern landing page, services listing, portfolio/projects with gallery, blog, contact form.
-   **Admin Panel**: Dashboard with stats, CRUD operations for all content types, image uploads.
-   **Tech Stack**: Laravel 12, Tailwind CSS, AOS (Animate On Scroll), Alpine.js.
