<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

---

## RBAC & Admin Dashboard (plain HTML)

What I implemented:

- Plain HTML login at `/login` (POST to `/login`).
- Role-check middleware `role:Admin` (checks `roles` / `model_has_roles` tables).
- Protected admin dashboard at `/admin` (Admin only) with server-side pagination (10 per page), search and column sort; add `?all=1` to load all rows without pagination.
- 403 page at `resources/views/errors/403.blade.php` for forbidden responses.

Notes / Usage:

- I used the existing `roles` and `model_has_roles` tables found in your DB. The middleware checks roles by name (e.g., `Admin`).
- If you need to reset a user's password, use Tinker or the DB. Example Tinker command:

    php artisan tinker
    >>> \App\Models\User::where('email','admin@example.com')->first()->update(['password' => bcrypt('newpassword')]);

- For convenience during local testing I added a **local-only** helper form at `GET /debug/reset-password` that lets you set a known password for any user by email (only registered when `app()->isLocal()`). After submitting the form you'll be redirected to `/login` with a success message.

- To run the app locally: `php artisan serve --port=8000` then open http://127.0.0.1:8000/login.

Verification steps (take screenshots as required):

Default accounts in your DB (examples found in database):

- Admin: `admin@example.com`
- Editor: `editor@example.com`
- Viewer: `viewer@example.com`

If you need to set/reset passwords for these accounts, run the following in Tinker and substitute the password you want:

    php artisan tinker
    >>> \App\Models\User::where('email','admin@example.com')->first()->update(['password' => bcrypt('Secret123')]);




1. Start the server and log in as an **Admin**, **Editor**, or **Viewer** (e.g., `admin@example.com`, `editor@example.com`, `viewer@example.com` — reset password first if needed). Navigate to the appropriate dashboard and capture screenshots:

    - `/admin` — Admin dashboard (Admin only), shows actions and full management UI.
    - `/editor` — Editor dashboard (Editor only), shows an **Edit** action (component-level UI change visible only to Editor and Admin). Clicking **Edit** opens an edit form where the Editor can update `name` and `email` for the selected user.
    - `/viewer` — Viewer dashboard (Viewer only), read-only table (no actions).

The `welcome` page now shows the authenticated user's name and role(s) (top-right), a **Logout** button, and conditional **Admin / Editor / Viewer** links depending on the user's role.
2. Log out, then log in as an **Editor** or **Viewer** and navigate to `/admin`. The page should return **403 Forbidden** (capture screenshot showing the 403 page).
3. For pagination test: on the dashboard verify 10 items per page and use the pagination links to move between pages.
4. For the "no pagination" scenario, append `?all=1` to `/admin` and capture the page load and response time (note the performance warning above).

I added a small helper route `GET /me/roles` (only available in local environment) to return the authenticated user's roles in JSON for quick debugging.
**Performance note:** Using `?all=1` will load all rows without pagination — with your 500,000 rows this can use a lot of memory and time; use it only for the test scenario and preferably on a machine with enough resources.



You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
