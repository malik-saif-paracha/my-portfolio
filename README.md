# Portfolio application setup

The portfolio now runs as a PHP application. Serve the project through PHP; opening `index.php` as a local file or with a static-only server will not run authentication.

## Requirements

- PHP 8.1 or newer with `pdo_mysql`, `openssl`, and `session` enabled.
- MySQL 5.7+ or a compatible MariaDB server.
- Composer 2.
- Apache with `.htaccess` enabled, or equivalent web-server rules that deny direct access to `config/`, `includes/`, `database/`, `bin/`, `vendor/`, and environment/configuration files.

## Database and local run

1. Create a dedicated MySQL application user with a strong password. Use a separate database administrator account to apply `database/setup.sql`; the script creates `portfolio_db` and the required tables.
2. Set the environment variables listed in `.env.example`. `config/database.php` reads them from the PHP process; the app does not load a credential file from the public web root. Keep real secrets in the host's environment/secret manager.
3. Install PHPMailer and start the PHP development server:

   ```powershell
   composer install --no-dev --optimize-autoloader
   php -S 127.0.0.1:8000 -t .
   ```

4. Open `http://127.0.0.1:8000/`. Do not use PHP's development server in production.

The database user needs only the privileges required by the app (`SELECT`, `INSERT`, `UPDATE`, and `DELETE`) on `portfolio_db.*`; it does not need permission to create databases or tables after setup.

## Initial administrator

Register the owner's account through the public registration page, then run this command on the server with the database environment configured:

```powershell
php bin/make-admin.php owner@example.com
```

The command is CLI-only, promotes an existing account, and does not create an account or assign a default password. Public registration always creates a regular user. Administrator accounts cannot be deactivated or deleted from the web dashboard.

## Email and verification

Email is sent only when Composer dependencies, a valid `APP_URL`, and all required `SMTP_*` settings are present. Set `APP_URL` to the site's HTTPS origin (for example, `https://portfolio.example.com`; keep any subdirectory in `APP_BASE_PATH`), then configure `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE` (`tls` or `ssl`), `SMTP_USER`, `SMTP_PASSWORD`, and `SMTP_FROM_EMAIL` in the server environment. Registration and password recovery explicitly report when email is unavailable; the application does not claim that an email was sent.

Email confirmation links are supported. Set `EMAIL_VERIFICATION_REQUIRED=1` only after SMTP has been tested. The default is `0`, so an unverified account may sign in while confirmation email remains optional. Password reset links are single-use, stored only as hashes, and expire after 30 minutes.

Set `APP_FORCE_HTTPS=1` in production behind HTTPS. Configure the web server's document root and access-deny rules for the private directories if it is not Apache.

## Security behavior

- Passwords use PHP's `password_hash()` / `password_verify()` APIs.
- Form submissions use session-bound CSRF tokens and PDO prepared statements.
- Sessions use strict mode, HTTP-only `SameSite=Lax` cookies, session ID renewal at login, and no-store response headers.
- Remember-me tokens are random, hashed in the database, rotated when used, and revocable at logout.
- Password reset increments the account authentication version and revokes remembered sessions.
- The admin dashboard lists basic account details only; it never exposes password hashes.
