# VenueTickets Discussion File Guide

Use this file during the project discussion to quickly locate the code you want to explain. Do not rename the actual Laravel files, because Laravel class loading, routes, and views depend on these names.

## Best Files To Open First

| File | What to explain |
| --- | --- |
| `README.md` | Full project overview, features, setup, demo accounts, and security summary. |
| `TEAM_SETUP.md` | Exact commands teammates should run after unzipping the project. |
| `routes/web.php` | Main route map for public pages, auth, profile, ticket verification, and admin pages. |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Backend admin access control. This is the best broken-access-control explanation file. |
| `app/Services/TicketQrCodeService.php` | Generates QR codes that scan to signed ticket verification links. |
| `app/Http/Controllers/TicketQrCodeController.php` | Displays the logged-in user's QR code page and blocks other users. |
| `tests/Feature/SecurityAccessTest.php` | Automated proof for admin protection, password hashing, logout, login, product permissions, and search safety. |
| `database/seeders/DatabaseSeeder.php` | Demo users, events, seats, promo codes, and products. |
| `resources/css/app.css` | Main frontend styling that gets compiled by Vite. |
| `resources/views/layouts/app.blade.php` | Main public layout wrapper for frontend pages. |
| `resources/views/components/admin-layout.blade.php` | Admin layout and sidebar navigation. |

## Routes

| File | What it does |
| --- | --- |
| `routes/web.php` | Defines all browser routes: home, events, products, auth, profile, checkout, tickets, admin resources, and QR ticket verification. |
| `routes/console.php` | Laravel console route file. Minimal in this project. |

## Security And Auth

| File | What it does |
| --- | --- |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Blocks non-admin users from `/admin` routes with a 403 response. |
| `app/Livewire/Auth/Register.php` | Registration logic, validation, and password hashing. |
| `resources/views/livewire/auth/register.blade.php` | Registration form UI. |
| `app/Livewire/Auth/Login.php` | Login form logic and authentication attempt. |
| `resources/views/livewire/auth/login.blade.php` | Login form UI. |
| `app/Http/Controllers/ProfileController.php` | Profile updates and password-change logic. |
| `resources/views/profile/edit.blade.php` | Profile and change-password page. |
| `resources/views/auth/forgot-password.blade.php` | Forgot-password request page. |
| `resources/views/auth/reset-password.blade.php` | Reset-password form page. |
| `resources/views/auth/verify-email.blade.php` | Email verification notice page. |
| `app/Http/Controllers/CertificateLoginController.php` | Optional client-certificate login demo for SSL/TLS discussion. |
| `SSL_SETUP.md` | Explains HTTPS and optional certificate setup for the lecture part. |

## Public Frontend Pages

| File | What it does |
| --- | --- |
| `resources/views/welcome.blade.php` | Public landing page. |
| `app/Livewire/HomePage.php` | Event browsing/search logic. |
| `resources/views/livewire/home-page.blade.php` | Event browsing/search UI. |
| `app/Livewire/SeatMap.php` | Event detail and seat-selection logic. |
| `resources/views/livewire/seat-map.blade.php` | Seat map UI. |
| `app/Livewire/Checkout.php` | Checkout logic for selected seats and tickets. |
| `resources/views/livewire/checkout.blade.php` | Checkout page UI. |
| `app/Livewire/MyTickets.php` | Logged-in user ticket list logic. |
| `resources/views/livewire/my-tickets.blade.php` | My Tickets page UI. |
| `app/Livewire/ResaleMarketplace.php` | Public resale marketplace logic. |
| `resources/views/livewire/resale-marketplace.blade.php` | Resale marketplace UI. |
| `app/Livewire/ListForResale.php` | Logic for listing a ticket for resale. |
| `resources/views/livewire/list-for-resale.blade.php` | Resale listing form UI. |
| `app/Http/Controllers/ProductController.php` | Public product list and product detail logic. |
| `resources/views/products/index.blade.php` | Public product list/search page. Good for XSS and SQL-injection discussion. |
| `resources/views/products/show.blade.php` | Public product detail page. |
| `resources/views/pdf/ticket.blade.php` | PDF ticket template. |
| `resources/views/tickets/qr.blade.php` | QR code page shown from My Tickets. |
| `resources/views/tickets/verify.blade.php` | Public verification page opened when the QR code is scanned. |
| `resources/views/support/show.blade.php` | Shared support page used by footer links. |

## Frontend Assets And Layout

| File | What it does |
| --- | --- |
| `resources/css/app.css` | Main custom CSS and Tailwind entry file. |
| `resources/js/app.js` | Main frontend JavaScript entry file. |
| `resources/js/bootstrap.js` | JavaScript bootstrap setup, including Axios. |
| `vite.config.js` | Vite build configuration for Laravel assets. |
| `package.json` | Frontend dependencies and scripts: `npm run dev` and `npm run build`. |
| `public/build/manifest.json` | Generated production asset manifest after `npm run build`. |
| `public/build/assets/*.css` | Generated compiled CSS. |
| `public/build/assets/*.js` | Generated compiled JavaScript. |
| `resources/views/layouts/app.blade.php` | Main public layout with Vite asset loading. |
| `resources/views/components/admin-layout.blade.php` | Admin layout and navigation. |

## Admin Controllers

| File | What it does |
| --- | --- |
| `app/Http/Controllers/Admin/DashboardController.php` | Admin dashboard data. |
| `app/Http/Controllers/Admin/EventController.php` | Admin event CRUD. |
| `app/Http/Controllers/Admin/VenueController.php` | Admin venue CRUD. |
| `app/Http/Controllers/Admin/ArtistController.php` | Admin artist CRUD. |
| `app/Http/Controllers/Admin/ZoneController.php` | Admin zone CRUD. |
| `app/Http/Controllers/Admin/SeatController.php` | Admin seat management. |
| `app/Http/Controllers/Admin/PricingController.php` | Admin pricing-tier CRUD. |
| `app/Http/Controllers/Admin/TicketController.php` | Admin ticket management. |
| `app/Http/Controllers/Admin/PromoCodeController.php` | Admin promo-code CRUD. |
| `app/Http/Controllers/Admin/ProductController.php` | Admin product CRUD with validation. |
| `app/Http/Controllers/Admin/UserController.php` | Admin user CRUD and role management. |

## Admin Views

| File group | What it does |
| --- | --- |
| `resources/views/admin/dashboard.blade.php` | Admin dashboard page. |
| `resources/views/admin/events/*.blade.php` | Event list, form, and show pages. |
| `resources/views/admin/venues/*.blade.php` | Venue list and form pages. |
| `resources/views/admin/artists/*.blade.php` | Artist list and form pages. |
| `resources/views/admin/zones/*.blade.php` | Zone list and form pages. |
| `resources/views/admin/seats/*.blade.php` | Seat list and create pages. |
| `resources/views/admin/pricing/*.blade.php` | Pricing-tier list and form pages. |
| `resources/views/admin/tickets/*.blade.php` | Ticket list and detail pages. |
| `resources/views/admin/promo-codes/*.blade.php` | Promo-code list and form pages. |
| `resources/views/admin/products/*.blade.php` | Admin product list, form, and detail pages. |
| `resources/views/admin/users/*.blade.php` | Admin user list, form, and detail pages. |

## Models

| File | What it represents |
| --- | --- |
| `app/Models/User.php` | Users, admin role flag, password hashing cast, auth features. |
| `app/Models/Event.php` | Concert/event records and relationships. |
| `app/Models/Artist.php` | Artist records. |
| `app/Models/Venue.php` | Venue records. |
| `app/Models/Zone.php` | Venue zones such as VIP or General. |
| `app/Models/Seat.php` | Individual seats inside zones. |
| `app/Models/PricingTier.php` | Event price per zone. |
| `app/Models/Order.php` | Purchase/order records. |
| `app/Models/Ticket.php` | Generated tickets, QR verification token, resale status. |
| `app/Models/PromoCode.php` | Discount codes. |
| `app/Models/Product.php` | Product CRUD/search demo model. |

## Ticketing Services And Jobs

| File | What it does |
| --- | --- |
| `app/Services/SeatReservationService.php` | Seat reservation and purchase coordination logic. |
| `app/Services/TicketQrCodeService.php` | Creates SVG QR codes and signed verification URLs. |
| `app/Jobs/GenerateTicketPdf.php` | Background job for ticket PDF generation. |

## Database Files

| File | What it creates |
| --- | --- |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Users, password reset tokens, and sessions/auth basics. |
| `database/migrations/0001_01_01_000001_create_cache_table.php` | Cache tables. |
| `database/migrations/0001_01_01_000002_create_jobs_table.php` | Queue jobs tables. |
| `database/migrations/2026_05_07_100001_create_venues_table.php` | Venues table. |
| `database/migrations/2026_05_07_100002_create_artists_table.php` | Artists table. |
| `database/migrations/2026_05_07_100003_create_events_table.php` | Events table. |
| `database/migrations/2026_05_07_100004_create_zones_table.php` | Zones table. |
| `database/migrations/2026_05_07_100005_create_seats_table.php` | Seats table. |
| `database/migrations/2026_05_07_100006_create_pricing_tiers_table.php` | Pricing tiers table. |
| `database/migrations/2026_05_07_100007_create_promo_codes_table.php` | Promo codes table. |
| `database/migrations/2026_05_07_100008_create_orders_table.php` | Orders table. |
| `database/migrations/2026_05_07_100009_create_tickets_table.php` | Tickets table. |
| `database/migrations/2026_05_07_100010_create_favorites_table.php` | User favorite events table. |
| `database/migrations/2026_05_07_100011_add_is_admin_to_users_table.php` | Admin role flag on users. |
| `database/migrations/2026_05_07_100012_create_products_table.php` | Products table for CRUD/security demo. |
| `database/seeders/DatabaseSeeder.php` | Demo users, events, seats, tickets-related data, promo codes, and products. |
| `database/factories/UserFactory.php` | Test/demo user factory. |

## Tests

| File | What it proves |
| --- | --- |
| `tests/Feature/SecurityAccessTest.php` | Security, access-control, QR verification, support-link, and product-search behavior. This is the most important test file to discuss. |
| `tests/Feature/ExampleTest.php` | Basic feature test placeholder. |
| `tests/Unit/ExampleTest.php` | Basic unit test placeholder. |
| `tests/TestCase.php` | Laravel base test case. |
| `phpunit.xml` | Test environment configuration using SQLite in memory. |

## Config Files Worth Mentioning

| File | What it controls |
| --- | --- |
| `.env.example` | Safe example environment file for teammates. |
| `config/auth.php` | Authentication providers and guards. |
| `config/database.php` | Database connection configuration. |
| `config/mail.php` | Mail/log mailer setup for verification and password reset demos. |
| `config/session.php` | Session settings. |
| `config/queue.php` | Queue settings for jobs. |

## Suggested Discussion Order

1. Start with `README.md` for project goals and features.
2. Open `routes/web.php` to show how the site is organized.
3. Explain auth with `Register.php`, `Login.php`, and `ProfileController.php`.
4. Explain authorization with `EnsureUserIsAdmin.php` and the admin route group in `routes/web.php`.
5. Explain frontend work with `resources/css/app.css`, `resources/views/layouts/app.blade.php`, and one Livewire view.
6. Explain database design with migrations and `DatabaseSeeder.php`.
7. Explain admin CRUD with `Admin/ProductController.php`, `Admin/UserController.php`, and their Blade views.
8. Finish with `tests/Feature/SecurityAccessTest.php` to prove the important security behavior works.
