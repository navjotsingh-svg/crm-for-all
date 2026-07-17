# Phase 0 — Foundation

Completed:

1. Laravel 12 + Breeze Inertia React TypeScript
2. Folder structure per architecture blueprint
3. Tables: companies, users (tenant fields), company_settings, activity_logs, permissions
4. BelongsToCompany trait + CompanyScope
5. Middleware: tenant, onboarding.completed, Spatie role/permission
6. CrmLayout sidebar matching product IA
7. Dark / light / system theme toggle (client)

Defaults approved at kickoff:

- Shared DB + company_id
- Spatie Permission with teams
- Billing deferred
- Industry packs start with General (+ profiles config for all industries)
