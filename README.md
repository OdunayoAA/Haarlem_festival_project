

# Haarlem Festival – PHP App Readme 🎭

## Important note (Windows + Git case sensitivity)

When testing the downloaded version from GitHub, you may run into issues caused by **folder/file name case changes** (Windows is case-insensitive, Git/Linux is case-sensitive).
Example: locally a folder might be `config`, but after pushing/pulling it becomes `Config`, which can break includes and views.

To avoid random “file not found” or login/database errors, this project expects:

* `app/Config/db.php` (capital **C**)
* View folder names to match exactly (case included)

---

## About the App

This project has been refactored from the original DentistApp into a **Haarlem Festival** web application.

Current scope focuses on **user accounts and authentication**:

* Visitors can create accounts and log in
* After login, visitors go directly to **/profile**
* Admin users can manage other users (create/edit/delete)
* Email features included:

  * Email verification (required before login)
  * Forgot password / reset password (SMTP)
  * Change email (forces re-verification)

---

## Roles

Only two roles exist now:

* **visitor** (default)
* **admin**

---

## What you can do

### Visitor

* Register
* Verify email before login
* Login / logout
* View profile page
* Change email (requires verification again)
* Forgot password + reset password

### Admin

Everything visitor can do, plus:

* View users list
* Create users
* Edit users
* Delete users

---

## Required environment file (SMTP)

This project uses `email.env` for SMTP configuration (for verify + reset links).

**Make sure `email.env` exists in the project root** and contains:

* `SMTP_HOST`
* `SMTP_PORT`
* `SMTP_USER`
* `SMTP_PASS`
* `SMTP_FROM`

> If SMTP is not configured, the app will throw:
> **“SMTP is not configured…”**

---

## Docker setup

### Start containers

```powershell
docker-compose up -d --build
```

### Access URLs

* App: `http://localhost:8082`
* phpMyAdmin: `http://localhost:8081`

### Ports used

* nginx: `8082:80`
* phpMyAdmin: `8081:80`
* mysql: `3307:3306`

> Ports were moved off defaults because your machine already had services running on `80` / `8080` / `3306`.

---

## Database setup

This app uses the database:

* **Haarlem_festival**

### Import SQL dump (example)

If you have a dump file, import like this:

```powershell
Get-Content .\Haarlem_festival.sql -Raw | docker compose exec -T mysql mariadb -uroot -psecret123 Haarlem_festival

```

### Create an admin user

If you created a user as visitor and want to promote them:

```sql
UPDATE users
SET role = 'admin', email_verified_at = NOW()
WHERE email = 'your@email.com';
```

---

## Tech stack

* PHP (custom MVC)
* FastRoute (routing)
* PDO + MariaDB
* Docker (nginx + php-fpm + mariadb + phpmyadmin)
* Bootstrap
* PHPMailer (SMTP)

---

## Project structure

* `app/public/`

  * `index.php` — front controller (session + routing)
* `app/src/Controllers/`

  * `HomeController.php`
  * `AuthController.php`
  * `UsersController.php`
* `app/src/Services/`

  * `AuthService.php`
  * `UserService.php`
  * `MailService.php`
* `app/src/Repository/`

  * `UserRepository.php`
* `app/src/Models/`

  * `User.php`
* `app/src/Views/`

  * `home/`
  * `auth/`
  * `users/`
  * `shared/` (navbar/footer/alerts)
* `app/src/Framework/`

  * `Controller.php`, `Database.php`, `BaseRepository.php`, `Validator.php`, `TempData.php`

---

## Routing (current)

Routes are defined in `app/public/index.php`.

### Public

* `GET /` (home)

### Auth

* `GET /login`
* `POST /login`
* `POST /logout`
* `GET /register`
* `POST /register`
* `GET /verifyEmail?token=...`
* `GET /forgetPassword`
* `POST /forgetPassword`
* `GET /resetPassword?token=...`
* `POST /resetPassword`
* `GET /changeEmail`
* `POST /changeEmail`

### Profile

* `GET /profile` *(visitor/admin after login)*

### Admin user management

* `GET /users`
* `GET /users/create`
* `POST /users/create`
* `GET /users/{id}/edit`
* `POST /users/{id}/edit`
* `POST /users/{id}/delete`

---

## Security notes

* **SQL injection protection:** queries use prepared statements (PDO)
* **XSS protection:** output escaped via `htmlspecialchars()`
* **Passwords:** stored hashed using `password_hash()`
* **Sessions:** login uses session storage (`$_SESSION['user']`)
* **Email verification enforced:** login blocked until `email_verified_at` is set

---

## GDPR / privacy (basic)

* Stores only: name, email, phone, address
* Passwords are hashed
* No tracking cookies; only session cookie used for login
