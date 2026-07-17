# Girafe IQ (SaaS)

Multi-tenant sales CRM built with **Laravel 12**, **AdminLTE**, and **MySQL**. Each company (tenant) gets an isolated workspace with leads, products, follow-ups, and team roles — suitable for any industry.

## Features

- **Multi-tenant SaaS** — Companies sign up and get isolated data (`company_id` scoping)
- **Subscription plans** — Tiered plans with usage limits
- **14-day trial** — Configurable via `SAAS_TRIAL_DAYS`
- **Hierarchy**
  - **Organization** (channel partner) → creates **Companies** → each company has **Staff** (sales agents)
- **Roles**
  - `super_admin` — Platform owner (manage tenants & plans)
  - `organization` — Channel partner (create companies, add staff to any company)
  - `admin` — Company owner (CRM + manage own staff)
  - `company` — Staff / sales agent
- **CRM** — Leads, follow-ups, products, statuses, bulk import, Meta/Google/LinkedIn webhooks

## Quick start (XAMPP)

1. Create database `genalcrm` in phpMyAdmin
2. Copy `.env.example` to `.env` and set `DB_*` credentials
3. Run:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
```

4. Open: `http://localhost/genalcrm/public`

## Default logins (after seed)

| Role | Email | Password |
|------|-------|----------|
| Platform admin | superadmin@genalcrm.local | superadmin123 |
| Channel partner | partner@genalcrm.local | partner123 |
| Company admin | admin@genalcrm.local | admin123 |
| Staff (demo) | staff@genalcrm.local | staff123 |

## Public routes

| URL | Description |
|-----|-------------|
| `/home` | Marketing landing |
| `/pricing` | Plans |
| `/signup` | Register new company |
| `/` | Login |

## Channel partner (organization)

- `/organization/dashboard` — Partner overview
- `/organization/companies` — List & create company accounts
- `/organization/companies/{id}/staff` — Add staff to a company

## Company admin

- `/staff` — Manage staff for your company

## Super admin

- `/superadmin/dashboard` — Platform stats
- `/superadmin/tenants` — Manage companies
- `/superadmin/plans` — Edit plan limits & pricing

## Config

`config/saas.php`, `config/crm.php`, and `.env`:

```
SAAS_NAME="Girafe IQ"
SAAS_TAGLINE="Sales CRM for Every Industry"
SAAS_TRIAL_DAYS=14
SAAS_SUPPORT_EMAIL=support@example.com
```

Customize labels (category, product, meetings, etc.) in `config/crm.php`.

## License

MIT
