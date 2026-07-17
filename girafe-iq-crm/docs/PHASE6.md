# Phase 6 — Automation, Messaging & Campaigns

Marketing & workflow automation layer.

## Built
- **Automation** (`/automation`) — trigger → action rules
- **WhatsApp** (`/whatsapp`) — templates, compose, outbound log
- **Email** (`/email`) — templates, compose, outbound log
- **Campaigns** (`/campaigns`) — draft + launch bulk sends to leads/customers
- Hooks on enquiry/lead/deal events to run matching rules

## Automation triggers
| Trigger | When |
|---|---|
| `enquiry.created` | New enquiry saved |
| `lead.created` | Lead created / converted |
| `lead.hot` | Lead temperature set to hot |
| `deal.won` | Deal moved to won stage |

## Actions
- Create follow-up
- Send email / WhatsApp (logged as sent in demo mode)
- Set lead temperature

## Campaigns
1. Create draft (channel + audience + body)
2. **Launch** → sends to all matching recipients, marks completed

## Try it
1. Log in: `admin@girafeiq.local` / `password`
2. **Automation** → rule: Enquiry created → Create follow-up (24h)
3. Add an enquiry → check **Tasks** for auto follow-up
4. **Email** / **WhatsApp** → save template · send a message
5. **Campaigns** → create draft → Launch

## Run migrations
```bash
cd girafe-iq-crm
php artisan migrate
```

## Next (Phase 7)
- Companies & Contacts modules
- Real WhatsApp / SMTP provider wiring
- Advanced automation conditions

See [PHASE7.md](./PHASE7.md).
