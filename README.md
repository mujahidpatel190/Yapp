# Yapp — Public Realtime Chat App (Version 1 MVP)

A minimal, public web-based chat app built with **PHP Laravel 13**, **Supabase** (Postgres + Auth + Realtime), **Blade**, **Tailwind CSS**, and **Alpine.js** (Composer-only CDN workflow — no Node.js or `npm` required).

## Architecture

1. **Auth in the browser**: Users sign up and log in using `@supabase/supabase-js`. Supabase returns a JWT access token stored in the browser session.
2. **Laravel verifies every API call**: The frontend sends `Authorization: Bearer <token>` on every `/api/*` request. `VerifySupabaseToken` verifies the token via `GET {SUPABASE_URL}/auth/v1/user` (cached for 60 seconds per token).
3. **Laravel writes to Postgres directly**: Laravel connects to Supabase Postgres over SSL (Session pooler, port `5432`) as the database owner — no `service_role` key is used anywhere.
4. **Row Level Security (RLS)**: Logged-in browsers can only `SELECT` from `profiles`, `rooms`, and `messages`. Direct browser `INSERT`/`UPDATE`/`DELETE` is blocked by Postgres RLS.
5. **Realtime**: Browsers subscribe to Supabase Realtime `INSERT` events on `public.messages` filtered by `room_id`.

## Setup for Teammates (Cloning from GitHub)

1. Clone the repository and install PHP dependencies:
   ```bash
   git clone <your-repo-url>
   cd Yapp
   composer install
   ```
2. Copy `.env.example` to `.env` and generate an app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Fill in your Supabase **Session pooler** (`port 5432`) database credentials, `SUPABASE_URL`, and `SUPABASE_ANON_KEY` in `.env` (never commit `.env`).
4. Ensure PHP's `pdo_pgsql` extension is enabled (`php -m`).
5. Run migrations and seed the `General` room:
   ```bash
   php artisan config:clear
   php artisan migrate
   php artisan db:seed --class=RoomSeeder
   ```
   > **Warning:** Never run `php artisan migrate:fresh` against Supabase. Always use `php artisan migrate` and `php artisan migrate:rollback`.
6. Start the app:
   ```bash
   php artisan serve --host=localhost --port=8000
   ```
7. Open `http://localhost:8000`.

## Version 1 Manual Acceptance Checklist

- [ ] **Register, verify, login, logout**: Create an account on `/register`, verify email (if Confirm email is enabled), sign in on `/login`, and click **Log out**.
- [ ] **Username onboarding**: First login redirects to `/onboarding`. Try an invalid username (`a` or `bad name!`) and a duplicate username to confirm validation works, then pick a valid unique username to enter `/chat`.
- [ ] **Realtime between two accounts**: Open `http://localhost:8000` in a normal window (Account A) and an Incognito window (Account B). Send messages from each — they appear instantly in both windows without duplicates.
- [ ] **Message validation**: Try sending whitespace-only (`"   "`) or >500 characters — both are rejected with a friendly inline error.
- [ ] **Rate limiting**: Send two messages within 1 second — the second shows *"Slow down! You can send 1 message per second."*
- [ ] **Ban enforcement**: In Supabase Table Editor → `profiles`, set `is_banned = true` on a test user and try sending a message — returns `403` with *"Your account has been banned from sending messages."*
- [ ] **RLS enforcement**: While logged in on `/chat`, open Browser DevTools (`F12`) → Console and run:
  ```js
  await window.supabaseClient.from('messages').insert({ room_id: 1, user_id: '00000000-0000-0000-0000-000000000000', username: 'hacker', text: 'bypass' })
  ```
  Confirm Supabase returns a **Row Level Security policy error** (write blocked).
- [ ] **XSS safety**: Send `<img src=x onerror=alert(1)>` as a message — it displays as harmless plain text, never executes.
- [ ] **Load older messages**: Send 35+ messages (or refresh with >30 messages), click **Load older messages** at the top, and confirm older messages prepend without jumping your scroll position.
- [ ] **Mobile layout**: Resize browser to mobile width (`< 768px`) — sidebar collapses behind the top-left menu button.
- [ ] **No secrets in Git**: Run `git status` and confirm `.env` is ignored and no `service_role` key exists anywhere in the repo.
