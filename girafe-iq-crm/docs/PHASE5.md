# Phase 5 — Settings, Documents & Calendar

Workspace configuration and supporting CRM modules.

## Built
- **Settings** (`/settings`) — Company profile, lead custom fields, pipeline stages
- **Documents** (`/documents`) — Upload files, link to lead/customer, download/delete
- **Calendar** (`/calendar`) — Month view of follow-ups by due date
- **Dashboard** — Quick links to Calendar & Settings

## Tabs in Settings
1. **Company** — name, industry, email, phone, timezone, currency
2. **Lead fields** — add/remove custom field definitions
3. **Pipeline stages** — add/remove stages (blocked if stage has deals)

## Flow
```
Settings → configure company & pipeline
Upload document → link to lead/customer
Schedule follow-up → appears on Calendar month grid
```

## Try it
1. Log in: `admin@girafeiq.local` / `password`
2. **Settings** → update company · add a lead field · add a pipeline stage
3. **Documents** → upload a file and link to a lead
4. **Calendar** → browse months; click events to open leads

## Run migrations + storage link
```bash
cd girafe-iq-crm
php artisan migrate
php artisan storage:link
```

## Next (Phase 6)
- Automation rules
- WhatsApp / Email modules
- Campaigns

See [PHASE6.md](./PHASE6.md).
