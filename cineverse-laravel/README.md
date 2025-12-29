# 🎬 CineVerse - Movie Database App

A beautiful, modern movie database application built with Laravel and TMDB API. Features user authentication, wishlists, and movie reviews.

![Laravel](https://img.shields.io/badge/Laravel-10.x-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## ✨ Features

- 🔍 **Browse & Search Movies** - Explore trending movies from TMDB
- 🎭 **Genre Filtering** - Filter movies by genre
- 👤 **User Authentication** - Register, login, and manage your account
- ❤️ **Wishlist System** - Save your favorite movies
- ⭐ **Reviews & Ratings** - Rate and review movies
- 📱 **Responsive Design** - Works on all devices
- 🌙 **Dark Theme** - Beautiful glassmorphism UI

## 🚀 Installation

### Prerequisites
- PHP 8.1+
- Composer
- MySQL / MariaDB
- XAMPP / Laragon

### Steps

1. **Clone the repository**
```bash
git clone https://github.com/anggayoga193-coder/Movie-Database-App.git
cd Movie-Database-App/cineverse-laravel
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Update `.env` file**
```env
DB_CONNECTION=mysql
DB_DATABASE=cineverse
DB_USERNAME=root
DB_PASSWORD=

TMDB_API_KEY=your_tmdb_api_key
```

5. **Create database & run migrations**
```bash
php artisan migrate
```

6. **Start the server**
```bash
php artisan serve
```

7. **Open** http://localhost:8000

## 🗄️ Database Tables

| Table | Description |
|-------|-------------|
| `users` | User accounts |
| `favorites` | User wishlists |
| `reviews` | Movie reviews & ratings |

## 🔧 Technologies

- **Backend:** Laravel 10
- **Database:** MySQL
- **API:** TMDB
- **Styling:** Custom CSS (Glassmorphism)
- **Icons:** Font Awesome 6

## 📄 License

MIT License

---
Made with ❤️ using [TMDB API](https://www.themoviedb.org/)
