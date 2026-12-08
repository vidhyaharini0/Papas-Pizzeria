# 🍕 Papa's Pizzeria

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Stripe](https://img.shields.io/badge/Stripe-Test%20Mode-635BFF?style=for-the-badge&logo=stripe&logoColor=white)

![License](https://img.shields.io/badge/License-MIT-success?style=for-the-badge)

**Live demo:** [papas-pizzeria.infy.click](https://papas-pizzeria.infy.click)
(test payments only: use card `4242 4242 4242 4242`, any future date, any 3 digits, and made-up details)

---

## 📖 Overview

Papa's Pizzeria is a full-stack restaurant ordering and management web application built with PHP, MySQL, JavaScript, HTML and CSS. Customers can browse the menu, order online and pay by card (Stripe test mode) or cash on delivery. Administrators manage products, orders, customers and messages from a separate dashboard.

It was built as a university project (Web Programming, University of Messina) and later improved for security and deployment.

---

## ✨ Features

### Customers
- Registration, login and logout
- Menu by category, product search and quick view
- Shopping cart
- Checkout with **Cash on Delivery** or **card payment through Stripe Checkout** (test mode)
- Order history with payment status
- Profile management and contact form

### Administrators
- Secure admin login and dashboard
- Product, order, customer and message management
- Mark orders as pending or completed

---

## 🔒 Security improvements

- Passwords are stored with PHP's `password_hash()`. Accounts that still have an old SHA-1 hash are upgraded automatically when they log in.
- Prices, totals and customer details are always read from the database, never from the browser, so they cannot be tampered with.
- Card payments use Stripe's hosted page: card numbers never touch this server. A payment is marked as paid only after the site confirms it with Stripe.
- Customers can only change their own cart.
- Database passwords and the Stripe key are read from environment variables (or an ignored `config.php`), never stored in the code.
- Only Stripe **test** keys are accepted.

---

## 🛠️ Technology stack

| Category | Technologies |
|---|---|
| Backend | PHP 8, PDO |
| Frontend | HTML5, CSS3, JavaScript |
| Database | MySQL 8 |
| Payments | Stripe Checkout (test mode) |
| Deployment | Docker, Docker Compose, XAMPP |

---

## 📁 Project structure

```text
admin/            Administrator pages
components/       Shared PHP (database, passwords, Stripe, headers)
css/  js/         Styles and scripts
images/           Static assets
uploaded_img/     Product images
migrations/       SQL changes for older databases

home.php  menu.php  cart.php  checkout.php  checkout_success.php
orders.php  login.php  register.php  profile.php  contact.php  about.php
init.sql          Database schema
demo_data.sql     Optional starter menu
Dockerfile  docker-compose.yml  .env.example  config.example.php
```

---

## 🚀 Run it locally

### Option A: Docker
```bash
git clone https://github.com/vidhyaharini0/Papas-Pizzeria.git
cd Papas-Pizzeria
cp .env.example .env        # then edit .env and choose passwords
docker compose up --build
```
Open http://localhost:8000. phpMyAdmin (local only) is at http://localhost:8080.

### Option B: XAMPP
1. Start Apache in XAMPP and run MySQL (for example the Docker database from `docker-compose.yml`).
2. Import `init.sql` (and optionally `demo_data.sql`) into a database called `papas_pizzeria`.
3. Put the project in `htdocs` and open it in the browser.

### Card payments (optional)
Create a free Stripe account, stay in **test mode**, and copy the secret key (`sk_test_...`). Set it as `STRIPE_SECRET_KEY` (environment variable, or in `config.php`). Never commit it. Without a key, only Cash on Delivery is shown.

### Upgrading an older database
Run `migrations/001_stripe_and_passwords.sql` once.

---

## ⚠️ Honest notes

- This is a learning and portfolio project, not a production shop.
- Payment confirmation happens when the customer returns to the site. A production version would also add a Stripe webhook.
- The demo takes no real orders and no real money.

---

## 🔮 Future enhancements

- Stripe webhook for payment confirmation
- Order tracking and email notifications
- Inventory management
- Role-based authorization improvements

---

## 🙏 Acknowledgements

Developed as part of the **Web Programming** course at the **University of Messina**.

## 📄 License

MIT License.
