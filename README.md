<div align="center">

# ☕ Cafe Manager — PHP & MySQL CRUD System

**A full-featured RTL Persian cafe management web application built with PHP 8, MySQL/MariaDB Stored Procedures, and Bootstrap 5.**

**سامانه جامع مدیریت کافه با رابط کاربری راست‌چین، ساخته‌شده با PHP 8، رویه‌های ذخیره‌شده MySQL/MariaDB و بوت‌استرپ ۵.**

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL / MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3%20RTL-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=for-the-badge)](LICENSE)

[English](#-english-documentation) • [فارسی](#-مستندات-فارسی)

</div>

---

## 📸 Visual Showcase / پیش‌نمایش تصویری

<p align="center">
  <img src="assets/screenshots/dashboard.png" alt="Cafe Manager Dashboard" width="88%" />
</p>

<p align="center">
  <img src="assets/screenshots/orders.png" alt="Cafe Manager Multi-Product Orders" width="88%" />
</p>

<details>
  <summary>🖼️ View Products, Employees & Database ER Diagram / مشاهده صفحات محصولات، کارمندان و نمودار ER</summary>
  <p align="center">
    <img src="assets/screenshots/products.png" alt="Products Management" width="88%" />
  </p>
  <p align="center">
    <img src="assets/screenshots/employees.png" alt="Employees Management" width="88%" />
  </p>
  <p align="center">
    <img src="docs/ER.png" alt="Cafe Manager ER Diagram" width="75%" />
  </p>
</details>

---

## 🇬🇧 English Documentation

### Overview & Key Features

**Cafe Manager** is a relational database-backed management system demonstrating clean **PHP + MySQL Stored Procedures**, multi-table normalization (`person` → `employe` & `customer`), and atomic order transactions.

- **Live KPI Dashboard (`index.php`):** Displays total order revenue, order count, products, customers, employees, persons, and recent orders.
- **Complete Entity CRUD via Stored Procedures:**
  - **Persons (`person.php`):** Base directory with national ID, contact info, address, and registration date.
  - **Employees (`employe.php`):** Role assignment, salary, hire date, and bank account linked via foreign key to `person`.
  - **Customers (`customer.php`):** Loyalty credit, last purchase date, and purchase count linked to `person`.
  - **Products (`product.php`):** Menu catalog with category, price, and description.
  - **Orders (`order.php`):** Multi-product orders backed by InnoDB transactions (`orderr` + `order_detail`) with automatic invoice sum aggregation.
- **Security & Architecture:**
  - Environment-based database credentials (`.env` / `.env.example`).
  - Session-backed CSRF token validation on every POST action.
  - Parameterized prepared statements (`mysqli`) and strict `htmlspecialchars` output escaping.
  - Shared RTL layout (`includes/layout.php`) and unified stylesheet (`assets/style.css`) with instant client-side table search.
- **Complete Reproducible SQL (`cafesql.sql`):** Includes all 6 tables, cascading foreign keys, 23 stored procedures, and ready-to-use Persian sample data.

### Tech Stack

- **Backend:** PHP 8.1+ (`mysqli`, strict types, sessions)
- **Database:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB, Stored Procedures, Transactions)
- **Frontend:** Bootstrap 5.3 RTL, Font Awesome 6, Vazirmatn font, Vanilla JavaScript

### Getting Started

#### Prerequisites
- PHP **8.1+** with `mysqli` extension enabled
- MySQL **8.0+** or MariaDB **10.6+**

#### Installation & Running Locally

```bash
# 1. Clone the repository
git clone https://github.com/eh3anm/cafemanger.git
cd cafemanger

# 2. Import the database schema, stored procedures, and sample data
mysql -u root -p < cafesql.sql

# 3. Configure environment variables
cp .env.example .env
# Edit .env with your DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS

# 4. Launch the built-in PHP development server
php -S 127.0.0.1:8000 -t project
```

Open `http://127.0.0.1:8000` in your browser.

### Usage Walkthrough

1. Start at the **Dashboard** (`index.php`) to view live metrics and recent orders.
2. Add base records in **Persons** (`person.php`), then assign them as **Employees** (`employe.php`) or **Customers** (`customer.php`).
3. Manage menu items under **Products** (`product.php`).
4. Create multi-item invoices under **Orders** (`order.php`) — edit or delete any row inline using the modal editor.

### Project Structure

```text
cafemanger/
├── assets/
│   └── screenshots/
│       ├── dashboard.png
│       ├── employees.png
│       ├── orders.png
│       └── products.png
├── docs/
│   └── ER.png                   # Entity-Relationship diagram
├── project/
│   ├── assets/style.css         # Shared RTL dashboard stylesheet
│   ├── includes/layout.php      # Shared sidebar & HTML layout helpers
│   ├── db.php                   # .env loader, mysqli connection & CSRF helpers
│   ├── index.php                # Live KPI overview dashboard
│   ├── main.html                # Redirect shim to index.php
│   ├── person.php               # Persons CRUD
│   ├── employe.php              # Employees CRUD
│   ├── customer.php             # Customers CRUD
│   ├── product.php              # Products CRUD
│   └── order.php                # Transactional multi-product Orders CRUD
├── cafesql.sql                  # Full schema, stored procedures & sample data
├── .env.example
├── LICENSE                      # MIT License
└── README.md
```

---

<div dir="rtl">

## 🇮🇷 مستندات فارسی

### معرفی و ویژگی‌های کلیدی

سامانه **مدیریت کافه (Cafe Manager)** یک وب‌اپلیکیشن مدیریت کافه با طراحی راست‌چین است که با **PHP 8** و **رویه‌های ذخیره‌شده (Stored Procedures) در MySQL/MariaDB** پیاده‌سازی شده است.

- **داشبورد آماری زنده (`index.php`):** نمایش مجموع فروش، تعداد سفارش‌ها، محصولات، مشتریان، کارمندان و آخرین سفارش‌ها.
- **عملیات کامل CRUD با رویه‌های ذخیره‌شده:**
  - **اشخاص (`person.php`):** ثبت کد ملی، نام، تماس، آدرس و تاریخ ثبت به‌عنوان موجودیت پایه.
  - **کارمندان (`employe.php`):** مدیریت سمت، حقوق، تاریخ استخدام و شماره حساب با ارتباط کلید خارجی به جدول `person`.
  - **مشتریان (`customer.php`):** مدیریت اعتبار، تاریخ آخرین خرید و تعداد خرید.
  - **محصولات (`product.php`):** مدیریت منوی کافه شامل نام، دسته‌بندی، قیمت و توضیحات.
  - **سفارشات (`order.php`):** ثبت و ویرایش سفارش‌های چندمحصولی با تراکنش اتمیک (`orderr` و `order_detail`) و محاسبه خودکار مبلغ کل.
- **امنیت و ساختار تمیز:** تنظیمات دیتابیس از طریق `.env`، محافظت CSRF در تمامی فرم‌ها، کوئری‌های پارامتری، پاک‌سازی خروجی‌ها در برابر XSS و جستجوی آنی در جداول.
- **فایل SQL کامل و آماده اجرا (`cafesql.sql`):** شامل تمام ۶ جدول، کلیدهای خارجی، ۲۳ رویه ذخیره‌شده و داده‌های نمونه فارسی.

### راه‌اندازی و اجرا

</div>

```bash
# ۱. کلون کردن مخزن
git clone https://github.com/eh3anm/cafemanger.git
cd cafemanger

# ۲. وارد کردن ساختار پایگاه داده، رویه‌های ذخیره‌شده و داده‌های نمونه
mysql -u root -p < cafesql.sql

# ۳. تنظیم متغیرهای محیطی
cp .env.example .env

# ۴. اجرای سرور داخلی PHP
php -S 127.0.0.1:8000 -t project
```

سپس در مرورگر آدرس `http://127.0.0.1:8000` را باز کنید.

---

## 📄 License & Author / مجوز و نویسنده

- **License:** Distributed under the **MIT License**. See [`LICENSE`](LICENSE) for full details.
- **مجوز:** این پروژه تحت مجوز **MIT** منتشر شده است. برای جزئیات بیشتر فایل [`LICENSE`](LICENSE) را مطالعه کنید.
- **Author / نویسنده:** [Ehsan Khodadust (`@eh3anm`)](https://github.com/eh3anm)