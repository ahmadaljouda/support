![Soft Circle Support Desk — Laravel 13, PostgreSQL, Arabic and English](docs/cover.png)

# Soft Circle Support Desk

Customers submit a ticket with an optional screenshot and receive a private tracking code. They can use the code to check the status and read the latest reply without creating an account. Staff manage tickets in a separate dashboard.

[Quick start](#quick-start) · [Try the workflow](#try-the-workflow) · [API](#api) · [Code guide](#code-guide)

## Try the workflow

After [local setup](#quick-start), open the customer and staff pages in separate browser windows.

| Step | Page | What to try |
| --- | --- | --- |
| 1 | [New ticket](http://127.0.0.1:8000/tickets/create) | Submit a test issue and copy the 40-character tracking code. |
| 2 | [Staff sign-in](http://127.0.0.1:8000/admin/login) | Sign in with the staff account you created. |
| 3 | [Dashboard](http://127.0.0.1:8000/admin/tickets) | Find the ticket, review the image, reply and select **In Progress**. |
| 4 | [Track ticket](http://127.0.0.1:8000/tickets/track) | Enter the code and confirm that the reply and new status appear. |

Switch between Arabic (RTL) and English (LTR), or use the theme button to try light and dark modes. All links above point to a local server.

## Quick start

Use **PHP 8.5** for the same environment used during development. The locked Symfony packages require at least PHP 8.4.1. Install Composer 2 and PostgreSQL, and enable the PHP extensions required by Laravel, including `pdo_pgsql`, `mbstring` and `fileinfo`. The Blade pages load CSS and JavaScript directly from [public/support](public/support). No frontend build is required for these pages.

1. Download and extract the repository. Open a terminal in the directory containing `artisan` and `composer.json`.
2. Create a local environment file and install the locked dependencies.

```sh
php -r "file_exists('.env') || copy('.env.example', '.env');"
composer install
php artisan key:generate
```

3. Create an empty database named `soft_circle_support` in PostgreSQL. Edit the following values in your local `.env` to match your PostgreSQL account.

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=soft_circle_support
DB_USERNAME=postgres
DB_PASSWORD=
```

4. Create the database tables and start the local server.

```sh
php artisan migrate
php artisan serve
```

Open [the support portal](http://127.0.0.1:8000). Keep that terminal open.

### Create a staff account

All accounts in the users table have dashboard access. Only create accounts for trusted staff. From a second terminal in the project directory, run `php artisan tinker` and enter the following. The password prompt hides the input. The User model hashes the password.

```php
\App\Models\User::create(['name' => 'Support', 'email' => 'staff@example.com', 'password' => \Laravel\Prompts\password('Choose a strong staff password', required: true)]);
exit
```

### Local data

Keep `.env`, tracking codes and uploaded images private. Ticket records live in PostgreSQL. Images are stored under `storage/app/public/tickets` and served through the authenticated staff route. Do not expose that directory with a public storage link. For production, move attachments to private storage and review staff permissions.

## API

Send `Accept: application/json`. The current integration supports two POST requests. Both use rate limiting and neither requires a Sanctum token. Anyone with a valid tracking code can retrieve that ticket's subject, description, status and reply.

### Submit a ticket

`POST /api/tickets` · JSON request body

```json
{
  "customer_name": "Sam",
  "customer_email": "sam@example.com",
  "subject": "Invoice download",
  "description": "The download button does not respond."
}
```

A successful request returns **201** with `id`, `message` and `tracking_token`. To attach an optional image, use `multipart/form-data` with the same fields and an `image` file up to 2 MB.

### Track a ticket

`POST /api/tickets/track` · Replace the placeholder with the code from the first response.

```json
{
  "tracking_token": "<your 40-character tracking code>"
}
```

A successful request returns **200**. Example response:

```json
{
  "id": 1,
  "subject": "Invoice download",
  "description": "The download button does not respond.",
  "status": "in_progress",
  "reply": "We are reviewing the download issue."
}
```

| Response | Meaning |
| --- | --- |
| 404 | No ticket matches the supplied 40-character code. |
| 422 | Validation failed. Check the input fields and code length. |
| 429 | Too many requests. Wait before retrying. |

## Code guide

| Area | Source |
| --- | --- |
| Web and API routes | [web.php](routes/web.php) · [api.php](routes/api.php) |
| Ticket handling | [Web controller](app/Http/Controllers/TicketController.php) · [API controller](app/Http/Controllers/ApiTicketController.php) |
| Staff authentication | [AuthController](app/Http/Controllers/AuthController.php) |
| Database | [Ticket model](app/Models/Ticket.php) · [Migrations](database/migrations) |
| Interface | [Blade views](resources/views) · [CSS](public/support/app.css) · [JavaScript](public/support/app.js) |
| Localization | [SetLocale](app/Http/Middleware/SetLocale.php) · [Arabic](lang/ar/messages.php) · [English](lang/en/messages.php) |

**Author** · [Ahmad Aljouda](https://github.com/ahmadaljouda)
