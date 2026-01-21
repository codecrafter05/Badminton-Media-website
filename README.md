# Badminton-Media-website

Website for BWF Para Badminton World Championships 2026 in Bahrain

## Features

- **Home Page**: Championship information and hero section
- **Media Gallery**: Day-by-day photo gallery (Day 1-10) with zoom and download functionality
- **Places to Visit**: Tourist attractions in Bahrain with categories, image sliders, and Google Maps integration
- **Admin Panel**: Filament-based admin panel for managing media, places, and categories
- **Analytics Dashboard**: Comprehensive visitor tracking and analytics

## Tech Stack

- Laravel 11
- Filament 3 (Admin Panel)
- MySQL/SQLite
- Bootstrap/jQuery
- GSAP Animations

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env`
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Seed database: `php artisan db:seed`
7. Link storage: `php artisan storage:link`
8. Serve the application: `php artisan serve`

## Admin Panel

Access the admin panel at `/admin` after creating a user.

## License

MIT
