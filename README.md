Quick Start — Run this project locally

These steps assume you have PHP (>=8.0), Composer, Node.js, and a MySQL server installed.

1. Clone the repository and install PHP dependencies:

```bash
composer install
```

2. Copy the environment file and set your environment values (DB credentials, app URL, etc.):

copy .env.example -> .env


Edit `.env` to set `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`. This project uses `SESSION_DRIVER=database` by default so ensure your database is reachable.

3. Generate the application key:

```bash
php artisan key:generate
```

4. Run database migrations (this creates users, sessions and other tables):

```bash
php artisan migrate
```

5. Install frontend dependencies and build assets:

```bash
npm install
npm run dev
```

6. Serve the application locally:

```bash
php artisan serve
# By default the app will be available at http://127.0.0.1:8000
```

7. Add an admin user (example)

```bash
php artisan tinker --execute="App\Models\User::create(['full_name' => 'Admin User', 'role' => 'admin', 'phone' => '0000000000', 'address' => 'Office', 'email' => 'admin@example.com', 'password' => 'adminpass']);"

```

Then visit the app and login with `admin@example.com` / `adminpass`.

Troubleshooting:

```bash
php artisan route:list
php artisan view:clear
php artisan cache:clear
```