# Hospital Response Management System

A PHP + MySQL hospital system with three portals: **patients**, **doctors** and **administrators**.

## Run it

**XAMPP / WAMP / LAMP**
1. Copy this folder into `htdocs` (or `www`) and start Apache and MySQL.
2. Open `http://localhost/<folder>/install.php` and press **Install database**.
3. Open `http://localhost/<folder>/`.

**Without a web server (PHP 8.1+ with mysqli)**
```
php -S localhost:8000
```
then open `http://localhost:8000/install.php`.

Database settings are in `config.php` (defaults: host `localhost`, user `root`, empty password, database `hms`).
You can also import `database/hms.sql` yourself with phpMyAdmin.

## Demo sign-ins
| Role    | Sign in                    | Password    |
|---------|----------------------------|-------------|
| Admin   | `admin`                    | `Test@12345`|
| Patient | `test@gmail.com`           | `Test@123`  |
| Doctor  | `test@demo.com`            | `Test@123`  |

Old passwords are upgraded to a secure hash the first time each account signs in.

## Structure
```
index.php, contact.php, install.php   landing page, contact form, installer
config.php                            database settings
core/                                 shared PHP (database, auth, layout, components)
assets/css, assets/js                 design system and behaviour
hrms/                                 patient portal
hrms/doctor/                          doctor portal
hrms/admin/                           admin portal
database/hms.sql                      schema and demo data
```
After installing you may delete `install.php`.
