# Medical Assistive System -- Complete Setup Guide

This guide explains **every step required to set up the system from
scratch**.\
It assumes **a coding environment with completely no development tools installed**.

The guide covers:

-   Installing Laravel Framework
-   Installing PHP
-   Installing Composer
-   Installing Node.js and npm
-   Installing MySQL
-   Installing Git
-   Installing Laravel CLI
-   Cloning the GitHub repository
-   Installing project dependencies
-   Configuring the environment
-   Running the backend and frontend

------------------------------------------------------------------------

# Laravel Framework Installation
There are 2 ways to install Laravel framework in your machine using Composer.

1) Via Laravel Installer
    - execute the line below 
      “composer global require laravel/installer”
      to install Laravel globally to your machine. You need to run this command just once. 

2) Via Composer Create-Project
    - execute the line below
     “composer create-project –prefer-dist laravel/laravel blog” 
     to install Laravel instance in a project folder. 

# It is recommended to install Laravel Globally.
Global Installation Steps:
1) After the installer stopped execution, similar to execute Composer, execute “laravel” command in the command line to ensure Laravel is successfully installed in your machine.

2) Then, go to your preferred directory and execute “laravel new blog” where “blog” is the project name, to initiate your new Laravel application project.
Sample Input: composer create-project laravel/laravel:8.6.* FileName

3) Then, go to CLI and change the working directory to your Laravel project. Subsequently, execute “php artisan serve” to host the web application on localhost. 

The continuing steps will be explained below.


------------------------------------------------------------------------

# 1. Install Required Software

Before installing Laravel or the project, install the required tools.

## 1.1 Install PHP

### Step 1 --- Download PHP

Go to:

https://windows.php.net/download/

Download:

    PHP 8.x Thread Safe ZIP

### Step 2 --- Extract PHP

Extract the ZIP file to:

    C:\php

### Step 3 --- Add PHP to PATH

1.  Open **Start Menu**
2.  Search **Environment Variables**
3.  Click **Edit system environment variables**
4.  Click **Environment Variables**
5.  Under **System Variables**, find **Path**
6.  Click **Edit**
7.  Click **New**
8.  Add:

```{=html}
<!-- -->
```
    C:\php

### Step 4 --- Verify Installation

Open terminal:

    php -v

Expected output:

    PHP 8.x.x

------------------------------------------------------------------------

# 2. Install Composer 

Composer is the dependency manager for PHP.

# For Windows Users:
### Step 1 --- Download Composer

Download from:

https://getcomposer.org/Composer-Setup.exe

! Note that it should be Version 7.3.0 and above. 


# For Mac iOS Users:
### Step 1 --- Download Composer
Copy and paste this into the Command Line Interface (CLI) to install Composer:

php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php -r "if (hash_file('sha384', 'composer-setup.php') === 'c8b085408188070d5f52bcfe4ecfbee5f727afa458b2573b8eaaf77b3419b0bf2768dc67c86944da1544f06fa544fd47') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"
php composer-setup.php
php -r "unlink('composer-setup.php');"

### Step 2 --- Install Composer

During installation:

Select PHP location:

    C:\php\php.exe


### Step 3 --- Verify Composer

Run:

    composer --version

Expected output:

    Composer version x.x.x

------------------------------------------------------------------------

# 3. Install Node.js and npm

Node.js is required for frontend dependencies.

### Step 1 --- Download Node.js

https://nodejs.org

Download **LTS version**.

### Step 2 --- Install Node.js

Follow installer defaults.

### Step 3 --- Verify Installation

    node -v
    npm -v

Example:

    v18.x.x
    9.x.x

------------------------------------------------------------------------

# 4. Install Git

### Step 1

Download:

https://git-scm.com/downloads

### Step 2

Install using default options.

### Step 3

Verify installation:

    git --version

------------------------------------------------------------------------

# 5. Install MySQL

### Step 1

Download MySQL:

https://dev.mysql.com/downloads/installer/

Install:

    MySQL Server
    MySQL Workbench

### Step 2

Create a database:

    medical_assist

------------------------------------------------------------------------

# 6. Install Laravel CLI

Run:

    composer global require laravel/installer

Add Composer global bin to PATH:

    C:\Users\YOUR_USERNAME\AppData\Roaming\Composer\vendor\bin

Verify installation:

    laravel --version

------------------------------------------------------------------------

# 7. Clone the Project Repository

Open terminal and run:

    git clone https://github.com/YOUR_USERNAME/medical-assistive-system.git

Navigate into the project:

    cd medical-assistive-system

------------------------------------------------------------------------

# 8. Install Backend Dependencies

Run:

    composer install

This installs:

-   Laravel Framework
-   Sanctum
-   DomPDF
-   Guzzle

If it doesn't work, use this:
composer require barryvdh/laravel-dompdf

------------------------------------------------------------------------

# 9. Install Frontend Dependencies

Run:

    npm install

This installs:

-   React
-   TailwindCSS
-   Axios
-   Framer Motion
-   Lucide Icons

------------------------------------------------------------------------

# 10. Install Frontend Subproject

If a **frontend folder exists**:

    cd frontend
    npm install
    cd ..

------------------------------------------------------------------------

# 11. Configure Environment Variables

Copy the environment template:

    cp .env.example .env

Open `.env` and configure database:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=medical_assist
    DB_USERNAME=root
    DB_PASSWORD=

------------------------------------------------------------------------

# 12. Generate Laravel Application Key

Run:

    php artisan key:generate

------------------------------------------------------------------------

# 13. Run Database Migrations

Run:

    php artisan migrate

If seeders exist:

    php artisan db:seed

------------------------------------------------------------------------

# 14. Build Frontend Assets

Development build:

    npm run dev

Production build:

    npm run build

------------------------------------------------------------------------

# 15. Run Laravel Server

Start the backend server:

    php artisan serve

Open:

    http://127.0.0.1:8000

------------------------------------------------------------------------

# 16. API Testing

Example API endpoint:

    POST http://127.0.0.1:8000/api/soap

Test using:

-   Postman
-   Curl
-   Insomnia

Example curl:

    curl -X POST http://127.0.0.1:8000/api/soap

------------------------------------------------------------------------

# 17. Development Workflow

Start backend:

    php artisan serve

Start frontend:

    npm run dev

------------------------------------------------------------------------

# 18. Useful Laravel Commands

Clear cache:

    php artisan cache:clear

Clear config:

    php artisan config:clear

Clear routes:

    php artisan route:clear

Optimize:

    php artisan optimize:clear

------------------------------------------------------------------------

# 19. Common Problems

## Composer memory errors

    composer install --ignore-platform-reqs

## Node modules errors

    rm -rf node_modules
    npm install

------------------------------------------------------------------------

# 20. Project Structure

    app/
    bootstrap/
    config/
    database/
    public/
    resources/
    routes/
    storage/

------------------------------------------------------------------------

# 21. Running the Full System

Start services:

1.  MySQL
2.  Laravel backend
3.  Frontend

Commands:

    php artisan serve
    npm run dev

------------------------------------------------------------------------

# Setup Complete

The Medical Assistive System should now be running locally.
