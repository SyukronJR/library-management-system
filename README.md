<div align="center">

# Perpustakaan (Dual-User Library Management)

![Laravel](https://img.shields.io/badge/Laravel-13.49.0-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3.30-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-Templates-F05340?style=flat-square&logo=laravel&logoColor=white)
![PowerShell](https://img.shields.io/badge/PowerShell-Windows-5391FE?style=flat-square&logo=powershell&logoColor=white)

</div>

Library management system built with **Laravel 13** and **MySQL** featuring a dual-user architecture: an admin panel for catalog, member, and loan operations, plus a public catalog with member authentication and self-service borrowing.

## Key Features

- **Dual-Guard Authentication**: Separate guards (`web` for admins on `users` table, `member` for members on `members` table) with guest/user redirect rules in `bootstrap/app.php` for `/login` vs `/member/login` and `/member/register`.
- **Member Registration & Code Generation**: Self-service registration (`MemberAuthController`) with unique `AGT-XXXXXX` `member_code` generation and automatic `member` guard login.
- **Public Catalog & Book Detail**: Browse books (`CatalogController`), inspect availability/stock, and submit loan requests from `/catalog/{book}`.
- **Dual-Channel Loans (Self-Service & Admin)**:
  - **Mandiri (`SELF_SERVICE`)**: Members submit loans from the catalog (`MemberLoanController@store`) with `user_id = null`, `source = 'SELF_SERVICE'`, stock locking (`lockForUpdate`), and atomic `stock_available` decrement.
  - **Datang ke Perpustakaan (`ADMIN`)**: Admins record walk-in loans (`LoanController@store`) with `user_id` set to the active admin and `source = 'ADMIN'`.
- **Admin Loan & Return Management**: Review all loans (including self-service submissions), inspect details, and process returns (`GOOD`, `DAMAGED`, `LOST`) with late/condition fine calculation (`/loans`, `/loans/{loan}/return`).
- **Member Loan History**: Dedicated `/member/loans` page showing a member's own borrowing records, due dates, status, and fines.

## Tech Stack

- **Web App**: Laravel 13.49.0, PHP 8.3.30, Eloquent ORM, Blade
- **Database**: MySQL (`users`, `members`, `categories`, `books`, `loans`, `loan_details`, `sessions`)
- **Tooling**: VS Code, Windows PowerShell, Git

## Folder Structure

```text
perpustakaan/
├── app/
│   ├── Http/Controllers/
│   │   ├── CatalogController.php
│   │   ├── LoanController.php
│   │   ├── MemberAuthController.php
│   │   └── MemberLoanController.php
│   └── Models/
│       ├── Book.php
│       ├── Loan.php
│       ├── LoanDetail.php
│       └── Member.php
├── bootstrap/
│   └── app.php                         # Multi-guard guest & authenticated redirects
├── config/
│   └── auth.php                        # web & member guards/providers
├── database/
│   └── migrations/
│       ├── ..._add_auth_columns_to_members_table.php
│       └── ..._add_source_and_nullable_user_id_to_loans_table.php
├── resources/views/
│   ├── catalog/
│   ├── layouts/catalog.blade.php
│   └── member/
│       ├── login.blade.php
│       ├── loans.blade.php
│       └── register.blade.php
├── routes/
│   └── web.php                         # Admin, catalog, and member/* routes
└── README.md

```

## Local Setup (Windows PowerShell)

1. **Configure Laravel environment** in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=
```

2. **Run migrations & clear caches**:

```powershell
cd C:\Users\muham\PROJECT\perpustakaan
php artisan migrate
php artisan optimize:clear
```

3. **Start Laravel server**:

```powershell
php artisan serve
```

4. **Verify workflows**:

- **Admin**: Sign in at `[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)`, manage books/members, and check self-service + admin loans at `/loans`.
- **Member (Incognito recommended)**: Register at `[http://127.0.0.1:8000/member/register](http://127.0.0.1:8000/member/register)` or sign in at `[http://127.0.0.1:8000/member/login](http://127.0.0.1:8000/member/login)`, open a book (`/catalog/{book}`), click **Ajukan Pinjam**, and verify at `/member/loans`.

## Author

Developed by **Muhammad Syukron** ([GitHub: SyukronJR](https://github.com/SyukronJR)).
