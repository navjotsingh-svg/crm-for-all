# Phase 7 — Companies, Contacts & Providers

B2B account management and messaging provider wiring.

## Built
- **Companies** (`/companies`) — B2B accounts (Account model; tenant is still `Company`)
- **Company detail** — update profile, add contacts, linked leads
- **Contacts** (`/contacts`) — people linked to accounts, primary contact flag
- **Settings → Providers** — SMTP email + WhatsApp Meta credentials
- **Automation conditions** — require email/phone, temperature, source filters
- Messaging dispatch uses configured provider (log / smtp / meta)

## Data model
```
Account (companies UI)
  └── Contacts
  └── Leads (optional link)
  └── Customers (optional link)
```

## Providers
| Channel | Drivers |
|---|---|
| Email | `log` (demo) · `smtp` (real Mail) |
| WhatsApp | `log` (demo) · `meta` (credentials validated + logged) |

## Automation conditions
Rules only fire when optional conditions match:
- Require email / phone
- Only if temperature = cold/warm/hot
- Only if lead source matches

## Try it
1. Log in: `admin@girafeiq.local` / `password`
2. **Companies** → add account → open → add contact
3. **Contacts** → see list · link to company
4. **Settings → Providers** → set email driver to log or SMTP
5. **Automation** → new rule with “Require email” condition

## Run migrations
```bash
cd girafe-iq-crm
php artisan migrate
```

## Next
Core CRM loop is complete. Optional follow-ups:
- Wire Meta WhatsApp Graph API HTTP send
- Import CSV for companies/contacts
- Lead ↔ account linking UI on lead detail
