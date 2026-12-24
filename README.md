# Alok Kumar — Developer Portfolio

A responsive developer portfolio built with Laravel, Vue 3, Tailwind CSS, and
SQLite. The interface includes a left-side desktop navigation, a mobile menu,
light/dark themes, project highlights, and a validated contact form.

## Requirements

- PHP 8.3+
- Composer
- Node.js 20.19+ or 22.12+
- SQLite / PDO SQLite

## Local setup

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

For hot-reload development, use two terminals after setup:

```powershell
npm run dev
```

```powershell
php artisan serve
```

The default database is `database/database.sqlite`. Contact enquiries are
validated, rate-limited, and stored in SQLite with the visitor's consent.
Set `PORTFOLIO_CONTACT_EMAIL` and configure a trusted Laravel mail transport
in `.env` to receive enquiry notifications. With no notification address
configured, enquiries are stored without sending email.

## Personalize before publishing

- Verify and update the bio, skills, project contributions, and experience.
- Replace the seeded portfolio example with publishable work and evidence.
- Add verified LinkedIn, GitHub, email, and CV links if desired.
- Confirm that the stated remote-work preference matches your plans.
- Configure production email delivery, HTTPS, and privacy disclosures.

The implementation checklist is in [docs/IMPLEMENTATION_PLAN.md](docs/IMPLEMENTATION_PLAN.md).
