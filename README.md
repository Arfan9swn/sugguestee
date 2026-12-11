# Sugguestee

Guestbook web application ("Buku Tamu") built with Laravel 13, Vue 3, Inertia.js v3, Tailwind CSS, and MySQL. All user-facing text is in **Bahasa Indonesia**.

## Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Frontend:** Vue 3 (Composition API) + Inertia.js v3
- **Styling:** Tailwind CSS
- **Database:** MySQL 8.0+
- **Auth:** Phone-number-only (name + phone, no password)
- **Locale:** Indonesian (`id`)

## Features

- **Masuk (Login):** Nama + Nomor Telepon. Existing phone logs in and updates the name if changed; new phone creates an account automatically.
- **Keluar (Logout):** Session-based logout from the navbar.
- **Komentar (Guestbook):**
  - Create, read, update, delete comments (max 500 characters).
  - Paginated feed, latest first, with author name, masked phone (`0812****789`), and Indonesian relative time (`2 jam yang lalu`).
  - Users can only edit/delete their own comments (enforced by `CommentPolicy`).
  - Delete confirmation modal.
  - Character counter ("X dari 500 karakter").
  - Empty state: "Belum ada komentar. Jadilah yang pertama menulis!"
- All labels, buttons, validation messages, flash messages, and seeded content are in Bahasa Indonesia.

## Requirements

- PHP 8.3+
- Composer
- Node.js 20+ & npm
- MySQL 8.0+ (or MariaDB 10.6+)

## Installation

```bash
# 1. Clone / open the project
cd sugguestee

# 2. Install PHP dependencies
composer install

# 3. Install JavaScript dependencies
npm install

# 4. Copy environment and configure MySQL
cp .env.example .env
# Edit .env: set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE,
# DB_USERNAME, DB_PASSWORD, and ensure APP_LOCALE=id / APP_FAKER_LOCALE=id_ID.

# 5. Generate application key
php artisan key:generate

# 6. Run migrations and seed the database
php artisan migrate --seed
# Seeds 10 users and 30 Indonesian comments.

# 7. Build frontend assets
npm run build
```

## Running the application

```bash
# Terminal 1: Laravel dev server
php artisan serve

# Terminal 2: Vite dev server (HMR)
npm run dev
```

Then open `http://localhost:8000`. You will be redirected to `/login` (Masuk). After logging in, you land on the comment feed (`/comments`).

## Database notes

- The `users` table has `name` and `phone` (unique) only — no password column.
- `comments.user_id` foreign key cascades on delete.
- Seed data uses `faker_locale = id_ID` for realistic Indonesian names/phones and natural Indonesian comment text.

## Project structure

```
app/Http/Controllers/AuthController.php      # Login / logout
app/Http/Controllers/CommentController.php   # Comment index/store/update/destroy
app/Http/Requests/StoreLoginRequest.php
app/Http/Requests/StoreCommentRequest.php
app/Http/Requests/UpdateCommentRequest.php
app/Policies/CommentPolicy.php               # Ownership authorization
app/Models/User.php                          # phone-only, maskedPhone accessor
app/Models/Comment.php
database/migrations/                         # users + comments tables
database/seeders/DatabaseSeeder.php          # 10 users, 30 Indonesian comments
lang/id/                                     # validation, auth, passwords, pagination
resources/js/Pages/Auth/Login.vue
resources/js/Pages/Comments/Index.vue
resources/js/Layouts/{GuestLayout,AppLayout}.vue
resources/js/Components/{CommentForm,CommentCard,ConfirmModal,Pagination}.vue
resources/js/Components/Icons/*.vue          # custom icon components
routes/web.php
```

## Testing

```bash
./vendor/bin/pest
```

## License

MIT
