# Dar Al-Mazad — Real-Time Auction Marketplace

A full-stack multi-page digital auction web platform built with PHP and MySQL featuring live countdowns, automatic bid and bidder log updates, and database transaction protection against concurrent bid conflicts.

## Live Demo

https://eman-pro.alwaysdata.net/mazad-live/

## Key Features and Pages

- `index.php`: Asymmetric split-view landing page with five animated welcome images, an interactive filmstrip bar, and live auction cards with real-time countdowns.
- `auctions.php`: Live auction hall with filtering by category such as luxury watches, rare collectibles, fine art and paintings, and electronics.
- `lot.php`: Live bidding room with automatic price and bidder history updates every four seconds and transactional locking to prevent bid collisions.
- `create-auction.php`: Page to publish a new auction lot with opening price, minimum bid increment, and auction duration.
- `my-bids.php`: User bidding history and real-time leading status across active auctions.
- `login.php`: Sign-in portal with a ready-to-use demo bidder account.
- `admin/login.php`: Private administration panel for managing welcome imagery and auction listings.

## Local Setup (XAMPP)

1. Move the `mazad-live` folder into `C:\xampp\htdocs\mazad-live`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/mazad-live/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Bidder Account:** Click the demo login button on the site or sign in with `bidder@mazad.io` / `demo1234`.
- **Admin Panel:** Open `http://localhost/mazad-live/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/mazad-live/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
```[cite: 10]

---

أي مشروع ننتقل إليه في الخطوة التالية؟
