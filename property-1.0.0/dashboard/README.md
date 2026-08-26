# Property Admin Dashboard

Premium real-estate admin dashboard built with PHP, MySQL, Bootstrap 5, Bootstrap Icons and Chart.js.

## Pages
- index.php — Dashboard
- properties.php — Property management
- users.php — Users
- inquiries.php — Inquiries/leads
- agents.php — Agents
- reports.php — Analytics/reports
- settings.php — Settings

## Assets
- assets/css/admin.css — custom dashboard styling
- assets/js/admin.js — dashboard interactions
- assets/bootstrap/ — place offline Bootstrap files here if needed

## Setup
1. Copy `admin` folder into your XAMPP project.
2. Open `config.php` and set the database name if yours is different.
3. Import/adjust `setup.sql` only for tables you do not already have.
4. Make sure your login sets `$_SESSION['user_id']`.
5. Open `/admin/index.php`.

## Important
The PHP queries assume common columns such as `properties.title`, `properties.location`, `properties.price`, `properties.status` and the user table columns used by the project. Adjust column names if your existing database uses different names.


## Shared Sidebar

`sidebar.php` is the single sidebar file used by every admin page.

Each page sets:
```php
$current_page = basename(__FILE__);
require "header.php";
```

`header.php` includes:
```php
include __DIR__ . "/sidebar.php";
```

Therefore, edit only `sidebar.php` when you want to change the admin navigation.
