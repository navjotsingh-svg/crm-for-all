# Girafe IQ — CRM Flow Chart

Source of truth for product onboarding and core CRM lifecycle.

## 1. Onboarding Flow

```mermaid
flowchart LR
  A["1. Sign up / Create account<br/>Name · Email/Phone · Company"] --> B["2. Choose industry<br/>Real Estate · Education<br/>Healthcare · Immigration · Other"]
  B --> C["3. Team size<br/>Just me · 2–5 · 6–20 · 20+"]
  C --> D["4. Choose lead sources<br/>Facebook Ads · Google Ads<br/>Website · WhatsApp · Instagram<br/>Referrals · Walk-ins · Excel/Other"]
  D --> E["5. Auto setup by Girafe IQ<br/>Pipeline · Lead Fields<br/>Follow-up Types · Dashboard<br/>Reports · Team Roles"]
  E --> F["6. Add / Import leads<br/>Add First Enquiry<br/>Import Leads · Connect Source<br/>Explore Sample Data"]
  F --> G["7. Dashboard ready<br/>Setup checklist<br/>Start Using Girafe IQ"]
```

## 2. Core CRM Flow

```mermaid
flowchart LR
  E1["1. Marketing Enquiries<br/>Ads · Website · WhatsApp · Instagram"] --> E2["2. Leads & Follow-ups<br/>Assign · Calls · Tasks<br/>Next follow-up · Temperature"]
  E2 --> E3["3. Sales Pipeline<br/>New → Contacted → Interested<br/>→ Demo/Visit → Negotiation<br/>→ Won / Lost"]
  E3 --> E4["4. Customers / Clients<br/>Details · Purchases · Payments<br/>Documents · Support · Upsell"]
  E4 --> E5["5. Team Performance<br/>Leads · Deals · Revenue<br/>Conversion · Response time"]
  E5 -.->|Feedback loop| E1
```

## 3. Dashboard Overview

```mermaid
flowchart TB
  subgraph Sidebar["Main Menu"]
    M1[Dashboard]
    M2[Enquiries]
    M3[Leads]
    M4[Pipeline]
    M5[Customers]
    M6[Tasks / Follow-ups]
    M7[Team]
    M8[Reports]
    M9[Settings]
  end

  subgraph Main["Dashboard"]
    KPI["Top cards<br/>New enquiries · Leads assigned<br/>Follow-ups due · Overdue<br/>Deals won · Pipeline value"]
    BOARD["Pipeline board<br/>Kanban stages"]
    TODAY["Today's actions<br/>Tasks · Follow-ups · Hot leads · Recent enquiries"]
    REPORTS["Reports snapshot<br/>Team · Source · Campaign · Conversion · Lost reasons"]
    QUICK["Quick links<br/>Add enquiry · Add lead · Schedule follow-up · Invite team"]
  end

  Sidebar --> Main
  KPI --> BOARD
  BOARD --> TODAY
  TODAY --> REPORTS
  REPORTS --> QUICK
```

## Tagline

**Every enquiry captured. Every follow-up tracked. Every sale measured.**

## Implementation map

| Chart step | App route / action |
|---|---|
| 1 Sign up | `/register` |
| 2–7 Onboarding | `/onboarding` |
| Marketing Enquiries | `/enquiries` (Phase 2+) |
| Leads & Follow-ups | `/leads`, `/tasks` |
| Sales Pipeline | `/pipeline` |
| Customers | `/customers` |
| Team Performance | `/team`, `/reports` |
| Dashboard | `/dashboard` |
