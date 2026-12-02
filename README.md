# Pioneerlane

Inventory Audit at Pioneerlane is how a Amsterdam shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Pioneerlane](docs/screenshots/dashboard.svg)

Inventory Audit is the retail desk Pioneerlane runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerlane
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0020`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerlane and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 120 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerlane uses Inventory Audit to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0020`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerlane only.

## Books

### Inventory Audit

Table `b0020_record`.

- **SKU** (`sku_code`, string)
- **Bin** (`bin_code`, string)
- **On hand** (`on_hand`, int)
- **Reorder at** (`reorder_at`, int)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Inventory Audit record 1 · Elena Horvat · Pioneerlane · 420.00
- Inventory Audit record 2 · Jonas Silva · Pioneerlane · 444.00
- Inventory Audit record 3 · Ines Horvat · Pioneerlane · 468.00
- Inventory Audit record 4 · Hugo Silva · Pioneerlane · 492.00

### Accounts · Inventory Audit

Table `b0020_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Inventory Audit party 1 · Greta Horvat · Pioneerlane · 431.00
- Inventory Audit party 2 · Luca Silva · Pioneerlane · 455.00
- Inventory Audit party 3 · Freya Horvat · Pioneerlane · 479.00
- Inventory Audit party 4 · Mateo Silva Pioneerlane · Pioneerlane · 503.00

### Money · Pioneerlane

Table `b0020_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Inventory Audit cash 1 · Clara Horvat · Pioneerlane · 442.00
- Inventory Audit cash 2 · Soren Silva · Pioneerlane · 466.00
- Inventory Audit cash 3 · Petra Horvat · Pioneerlane · 490.00
- Inventory Audit cash 4 · Nolan Silva · Pioneerlane · 514.00

### Crew · Amsterdam

Table `b0020_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Inventory Audit crew 1 · Elena Horvat Pioneerlane · Pioneerlane · 453.00
- Inventory Audit crew 2 · Jonas Silva Pioneerlane · Pioneerlane · 477.00
- Inventory Audit crew 3 · Ines Horvat Pioneerlane · Pioneerlane · 501.00
- Inventory Audit crew 4 · Hugo Silva Pioneerlane · Pioneerlane · 525.00

### Suppliers · Inventory Audit

Table `b0020_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Inventory Audit supply 1 · Greta Horvat Pioneerlane · Pioneerlane · 464.00
- Inventory Audit supply 2 · Luca Silva Pioneerlane · Pioneerlane · 488.00
- Inventory Audit supply 3 · Freya Horvat Pioneerlane · Pioneerlane · 512.00
- Inventory Audit supply 4 · Mateo Silva Pioneerlane · Pioneerlane · 536.00

### Diary · Pioneerlane

Table `b0020_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Inventory Audit diary 1 · Clara Horvat Pioneerlane · Pioneerlane · 475.00
- Inventory Audit diary 2 · Soren Silva Pioneerlane · Pioneerlane · 499.00
- Inventory Audit diary 3 · Petra Horvat Pioneerlane · Pioneerlane · 523.00
- Inventory Audit diary 4 · Nolan Silva Pioneerlane · Pioneerlane · 547.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Pioneerlane | manager@inventory-audit.test | password | Money, crew, and suppliers |
| Jonas Silva Pioneerlane | staff@inventory-audit.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Inventory Audit**. The first sample already there is “Inventory Audit record 1 · Elena Horvat · Pioneerlane”.
3. The lead checks **Money · Pioneerlane** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Inventory Audit**.
5. The day closes with a line on **Diary · Pioneerlane**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerlane uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerlane**, or turn a retail note into a customer message in the language of Netherlands.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Pioneerlane uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `PION-0020`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Inventory Audit stay readable in the local script. A post, a knowledge article, or a record title from **Inventory Audit** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerlane in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

