# CineVerse - Movie Recommendation Website

CineVerse is a colorful movie recommendation and booking website built with **HTML, CSS, JavaScript, PHP, and MySQL**.

## Features

- Public home page with immersive 3D-style hero animation and colorful gradients.
- Movie catalog with category filters for **Sci-Fi**, **Horror**, **New Release**, and **Top Rated**.
- User registration and login.
- Admin login and dashboard.
- Movie detail pages with an auto-playing opening clip that ends after 10 minutes.
- Ratings and reviews system.
- Ticket booking workflow.
- Personalized recommendations based on user ratings.
- MySQL schema with seed data for demo accounts, movies, ratings, and bookings.

## Demo accounts

- **Admin:** `admin@cineverse.test` / `Admin@123`
- **User:** `user@cineverse.test` / `User@123`

## Project structure

- `index.php` - landing page
- `movies.php` - movie catalog and filters
- `movie.php` - movie details, clip, and ratings
- `booking.php` - ticket booking form
- `login.php` / `register.php` - user auth
- `user.php` - user dashboard
- `admin/login.php` / `admin/index.php` - admin auth and dashboard
- `includes/` - database, auth, and query helpers
- `assets/css/style.css` - complete visual styling and 3D-inspired effects
- `assets/js/app.js` - interactive tilt cards and clip timer
- `sql/schema.sql` - MySQL schema and starter data

## Setup

1. Create a MySQL database and import `sql/schema.sql`.
2. Update `config.php` if your MySQL host, database, username, or password are different.
3. Serve the project with PHP:

   ```bash
   php -S localhost:8000
   ```

4. Open `http://localhost:8000`.
