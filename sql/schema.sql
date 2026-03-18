CREATE DATABASE IF NOT EXISTS cineverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cineverse;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    tagline VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(80) NOT NULL,
    release_year YEAR NOT NULL,
    duration VARCHAR(20) NOT NULL,
    poster_url VARCHAR(255) NOT NULL,
    trailer_url VARCHAR(255) NOT NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_movie (user_id, movie_id),
    CONSTRAINT ratings_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT ratings_movie_fk FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    booking_date DATETIME NOT NULL,
    seat_label VARCHAR(20) NOT NULL,
    tickets INT NOT NULL DEFAULT 1,
    total_price DECIMAL(8,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT bookings_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT bookings_movie_fk FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password_hash, role) VALUES
('Admin Director', 'admin@cineverse.test', '$2y$12$Do/9fbGmMPS9C.o9ae0ImOF/yD6rHcXZm5XduWRX9Jqd97gdRqZBG', 'admin'),
('Demo Viewer', 'user@cineverse.test', '$2y$12$m7MWwvmrsKru76Jtwayrq.IZ7MbhX/gCJ7KmP9FsyEH4C6/ZjEab2', 'user')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO movies (title, tagline, description, category, release_year, duration, poster_url, trailer_url, is_featured) VALUES
('Nebula Drift', 'A rogue pilot outruns a sentient storm.', 'A vibrant sci-fi odyssey where a salvage crew uncovers a living nebula that can rewrite memory, forcing them to choose between truth and survival.', 'Sci-Fi', 2026, '2h 08m', 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/bLvqoHBptjg', 1),
('Echoes Below', 'Every sound in the basement answers back.', 'A sleek horror thriller set in an abandoned underwater research station where sound becomes the monster hunting the final survivors.', 'Horror', 2025, '1h 49m', 'https://images.unsplash.com/photo-1502134249126-9f3755a50d78?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/smTK_AeAPHs', 1),
('Prism City', 'Color can change the future.', 'An architect discovers a hidden layer of reality in a neon metropolis, where every building glows with encoded predictions of tomorrow.', 'New Release', 2026, '2h 02m', 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/lydl8Y4YzUQ', 1),
('Midnight Howl', 'The forest remembers every visitor.', 'Five friends enter a bioluminescent national park and uncover a predatory ritual that awakens with each full moon.', 'Horror', 2024, '1h 56m', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/BwPL0Md_QFQ', 0),
('Starline Protocol', 'Humanity needs one more impossible jump.', 'A rescue captain leads a final wormhole mission to recover colonists stranded beyond mapped space while an AI learns to disobey.', 'Sci-Fi', 2025, '2h 14m', 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/uYPbbksJxIg', 1),
('Golden Rewind', 'Tonight, every memory gets a second premiere.', 'A crowd-pleasing top-rated drama with musical visuals, where an aging projectionist can replay audience memories on the theater screen.', 'Top Rated', 2023, '1h 52m', 'https://images.unsplash.com/photo-1518998053901-5348d3961a04?auto=format&fit=crop&w=900&q=80', 'https://www.youtube.com/embed/hA6hldpSTF8', 1)
ON DUPLICATE KEY UPDATE tagline = VALUES(tagline);

INSERT INTO ratings (user_id, movie_id, rating, review) VALUES
(2, 1, 5, 'Stunning visuals and the recommendation vibe is spot on.'),
(2, 3, 4, 'Loved the neon worldbuilding and soundtrack.')
ON DUPLICATE KEY UPDATE review = VALUES(review), rating = VALUES(rating);

INSERT INTO bookings (user_id, movie_id, booking_date, seat_label, tickets, total_price) VALUES
(2, 1, '2026-04-02 19:30:00', 'B12', 2, 29.00)
ON DUPLICATE KEY UPDATE seat_label = VALUES(seat_label);
