# Changelog

## Final Combined Submission

### Merged

- Used `VenueTickets` as the base because it contained the complete ticketing database, user Livewire flows, migrations, seeders, models, ticket PDF/QR generation, checkout, and resale logic.
- Merged admin controllers and Blade views from `VenueTicketsAdmin`.
- Moved all admin routes to `/admin` with `admin.*` route names to avoid conflicts with public event routes.
- Kept event, venue, artist, zone, seat, pricing, promo code, ticket, order, favorites, and resale features.

### Added

- `EnsureUserIsAdmin` middleware.
- Admin-only user management.
- Admin-only product CRUD.
- Public product browsing and safe search.
- Profile edit page.
- Change password page.
- Forgot password and reset password routes/views.
- Email verification routes/views.
- Optional certificate login route using `SSL_CLIENT_CERT`.
- `Product` model and migration.
- Product seed data.
- Feature tests for admin access control, product authorization, password hashing, logout, change password, and search safety.
- `SSL_SETUP.md`.

### Fixed

- Unified auth into one login/register/logout flow.
- Added backend admin authorization instead of relying on hidden UI links.
- Removed unused Filament dependency so the app installs on the current XAMPP PHP setup without requiring `ext-intl`.
- Removed stale package cache files that referenced removed providers.
- Added route namespace protection for admin CRUD.
- Added missing docs for setup, lecture discussion, security controls, email testing, and certificate login.

### Security Improvements

- All new state-changing forms include CSRF tokens.
- All new inputs are validated.
- Passwords are hashed and never displayed.
- Admin role changes are controlled by backend routes.
- Normal users receive 403 on admin URLs.
- Product and user CRUD use Eloquent, validation, and escaped Blade output.
- `.env.example` uses safe placeholders.
