# Toy World

A PHP e-commerce website for browsing toys, managing a shopping cart and placing orders. Includes customer accounts, wishlists, product reviews, vouchers and an administration dashboard.

## Features

- **Product catalogue** — browse toy categories, search products and view product details.
- **Customer accounts** — registration, sign-in, profile settings and password recovery.
- **Shopping cart and wishlist** — manage purchases and save products for later.
- **Checkout** — manage delivery addresses, apply vouchers and connect to Stripe Checkout.
- **Orders and reviews** — track purchases, submit product reviews and view replies.
- **Email workflows** — account and customer communication through PHPMailer.
- **Administration** — manage products, customers, orders, vouchers and feedback.
- **Access control** — role-based permissions for administration features.
- **Appearance** — light and dark theme support.

## Tech stack

PHP · MySQL · PDO · HTML · CSS · JavaScript · Stripe PHP SDK · PHPMailer · Google reCAPTCHA

## Getting started

Use PHP 8.2 or later with MySQL and the `pdo_mysql`, `curl`, `mbstring` and `openssl` extensions. XAMPP can provide the local PHP and MySQL environment.

```bash
git clone https://github.com/luoyu74/toys-website.git
cd toys-website
```

Copy `config/local.example.php` to `config/local.php` and enter your local database and service settings. The bundled Stripe and PHPMailer libraries are included in the repository.

### Set up the demo database

Start MySQL and choose a dedicated development database name in `config/local.php` (the example uses `toy_world_demo`). The following command recreates that configured database and adds the product catalogue and synthetic demo accounts.

```powershell
# Windows PowerShell — choose a local demo password
$env:DEMO_PASSWORD = "choose-your-demo-password"
php reset_database.php --confirm-reset
```

```bash
# macOS / Linux
DEMO_PASSWORD="choose-your-demo-password" php reset_database.php --confirm-reset
```

Demo usernames are `demo_member_1` and `demo_admin_1`. They use the password supplied above.

### Run the website

```bash
php -S localhost:8000 -t .
```

Open [localhost:8000](http://localhost:8000). For XAMPP, you can also serve the repository as an Apache document root.

## Service configuration

Configure the following in `config/local.php`:

| Service | Settings |
| --- | --- |
| MySQL | Database host, username, password and database name |
| Email | SMTP host, port, credentials and sender address |
| Stripe | Test secret key for Checkout |
| Google reCAPTCHA | Site key and secret key |
| Google Maps | API key for address lookup |

Environment variables with the same names take precedence over the local configuration file.

## Project structure

```text
admin/                 Administration pages
pages/                 Authentication, catalogue, cart, orders and checkout
helper/                Database, authentication and email helpers
config/                Local configuration template
partials/              Shared page components
assets/                Stylesheets, JavaScript and product images
phpmailer/             Email library
stripe-php-master/     Stripe PHP SDK
reset_database.php     Local demo database setup
```
