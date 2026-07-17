# Phase 3 — Pipeline, Tasks & Lead Detail

Core CRM flow step 3 from the Girafe IQ flow chart.

## Built
- **Pipeline** (`/pipeline`) — Kanban board with deals per stage, move between stages
- **Tasks** (`/tasks`) — Follow-ups with filters (pending, today, overdue, completed)
- **Lead detail** (`/leads/{id}`) — Profile, update status, schedule follow-ups, activity timeline
- **Auto deals** — New leads automatically get a deal in the default pipeline
- **Dashboard** — Pipeline value, deals won, today's follow-ups

## Flow
```
Lead created → Deal in pipeline (Discovery)
Schedule follow-up → Tasks list + lead timeline
Move deal stage → Won/Lost tracked on pipeline
```

## Try it
1. Log in: `admin@girafeiq.local` / `password`
2. Add enquiry → convert to lead (deal appears on **Pipeline**)
3. Open lead → schedule follow-up → see on **Tasks** & activity timeline
4. Move deal across pipeline stages

## Run migrations
```bash
cd girafe-iq-crm
php artisan migrate
```

## Next (Phase 4)
- Customers / clients module
- Team management & roles UI
- Reports snapshot

See [PHASE4.md](./PHASE4.md).
