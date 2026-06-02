# RealEstate CRM (SaaS)

Multi-tenant real estate CRM built with **Laravel 12**, **AdminLTE**, and **MySQL**. Each agency (tenant) gets an isolated workspace with leads, projects, follow-ups, and team roles.

## Features

- **Multi-tenant SaaS** — Agencies sign up and get isolated data (`company_id` scoping)
- **Subscription plans** — Starter, Professional, Enterprise with usage limits
- **14-day trial** — Configurable via `SAAS_TRIAL_DAYS`
- **Hierarchy**
  - **Organization** (channel partner) → creates **Companies** (agency accounts) → each company has **Staff** (sales agents)
- **Roles**
  - `super_admin` — Platform owner (manage tenants & plans)
  - `organization` — Channel partner (create companies, add staff to any company)
  - `admin` — Company owner (CRM + manage own staff)
  - `company` — Staff / sales agent
- **CRM** — Leads, follow-ups, projects, statuses, bulk import, Meta webhooks

## Quick start (XAMPP)

1. Create database `real_state_crm` in phpMyAdmin
2. Copy `.env.example` to `.env` and set `DB_*` credentials
3. Run:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
```

4. Open: `http://localhost/realStateCRM/public`

## Default logins (after seed)

| Role | Email | Password |
|------|-------|----------|
| Platform admin | superadmin@realstatecrm.local | superadmin123 |
| Channel partner | partner@realstatecrm.local | partner123 |
| Agency admin | admin@girafe.com | admin123 |
| Staff (demo) | staff@realstatecrm.local | staff123 |

## Public routes

| URL | Description |
|-----|-------------|
| `/home` | Marketing landing |
| `/pricing` | Plans |
| `/signup` | Register new agency |
| `/` | Login |

## Channel partner (organization)

- `/organization/dashboard` — Partner overview
- `/organization/companies` — List & create company accounts
- `/organization/companies/{id}/staff` — Add staff to a company

## Company admin

- `/staff` — Manage staff for your company

## Super admin

- `/superadmin/dashboard` — Platform stats
- `/superadmin/tenants` — Manage agencies
- `/superadmin/plans` — Edit plan limits & pricing

## Config

`config/saas.php` and `.env`:

```
SAAS_NAME="RealEstate CRM"
SAAS_TRIAL_DAYS=14
SAAS_SUPPORT_EMAIL=support@example.com
```

## License

MIT
