# Phase 4 — Customers, Team & Reports

Core CRM flow steps 4–5 from the Girafe IQ flow chart.

## Built
- **Customers** (`/customers`) — clients from won deals + manual add
- **Customer detail** (`/customers/{id}`) — status, LTV, notes, linked deal/lead
- **Auto customers** — moving a deal to Won creates a customer
- **Team** (`/team`) — invite members, assign roles, activate/deactivate
- **Reports** (`/reports`) — funnel, source, team performance, temperature, lost reasons
- **Dashboard** — customer count KPI + Reports / Customers quick links

## Flow
```
Deal moved to Won → Customer created
Invite team member → role assigned → temp password shown
Reports → conversion funnel + source + team metrics
```

## Try it
1. Log in: `admin@girafeiq.local` / `password`
2. **Pipeline** → move a deal to Closed Won → see **Customers**
3. **Team** → Invite member (note temp password in flash)
4. **Reports** → review funnel & team performance

## Run migrations
```bash
cd girafe-iq-crm
php artisan migrate
```

## Next (Phase 5)
- Settings (company, lead fields, pipeline stages)
- Documents / attachments
- Calendar view for follow-ups

See [PHASE5.md](./PHASE5.md).
