# Sylva-Homes

Demo website for **Sylva Home HTMS** (*House of Tiles, Marbles & Sanitary* — `@sylvahomehtms.dibrugarh`) in **Dibrugarh, Assam**, built with **Laravel 13 & PHP Blade**.

## Features
- **Architectural Preloader & Modern Scroll Motion:** SVG hexagonal interlocking emblem preloader, scroll-progress hairline, `IntersectionObserver` staggered reveals, curtain image transitions, scroll parallax, and kinetic scroll-to-top ring.
- **Full-Bleed 4K Hero & Live Scene Switcher:** Interactive vignette switcher across showroom bays (`10.5×5.5 ft` Italian slabs, `40+` granite swing-racks, arched LED vanities, and Assam uPVC).
- **Dedicated Pages for Every Navbar Tab:**
  - `/` — Flagship Overview
  - `/collections` — HTMS + PMH Pillars, 3D Flip Partner Brand Grid & Atelier Philosophy
  - `/explorer` — Interactive 3D Spec Flip Material Explorer (`?category=` filtering + persistent Shortlist)
  - `/calculator` — Tile & Slab Area Estimator with 10% wastage toggle & format reference guide
  - `/instagram` — `@sylvahomehtms.dibrugarh` Lookbook & BAIC Expo Guwahati 2026 showcase
  - `/showrooms` — Chiring Chapori (HTMS) & South Amolapatty (PMH) branch details + SQLite-backed consultation booking (`POST /consultation`)

## Local Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Or serve directly via **XAMPP Apache** (e.g. `http://localhost:8080/Sylva%20Homes/`).
