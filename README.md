# Cleardesk

Tax Tracker Food at Cleardesk is how a Accra kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Cleardesk](docs/screenshots/dashboard.svg)

Tax Tracker Food is the restaurant desk Cleardesk runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cleardesk
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0124`
- Three roles: owner, lead, and floor
- Sample rows that name Cleardesk and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 224 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cleardesk uses Tax Tracker Food to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0124`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cleardesk only.

## Books

### Tax Tracker Food

Table `b0124_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Amount** (`money_amount`, decimal)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Tax Tracker Food record 1 · Amara Abebe Cleardesk · Cleardesk · 2396.00
- Tax Tracker Food record 2 · Chika Adebayo Cleardesk · Cleardesk · 2420.00
- Tax Tracker Food record 3 · Kwame Abebe Cleardesk · Cleardesk · 2444.00
- Tax Tracker Food record 4 · Amina Adebayo Cleardesk · Cleardesk · 2468.00

### Accounts · Tax Tracker Food

Table `b0124_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Tax Tracker Food party 1 · Jelani Abebe Cleardesk · Cleardesk · 2407.00
- Tax Tracker Food party 2 · Zuri Adebayo Cleardesk · Cleardesk · 2431.00
- Tax Tracker Food party 3 · Kofi Abebe Cleardesk · Cleardesk · 2455.00
- Tax Tracker Food party 4 · Ayo Adebayo Cleardesk · Cleardesk · 2479.00

### Money · Cleardesk

Table `b0124_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Tax Tracker Food cash 1 · Imani Abebe Cleardesk · Cleardesk · 2418.00
- Tax Tracker Food cash 2 · Thabo Adebayo Cleardesk · Cleardesk · 2442.00
- Tax Tracker Food cash 3 · Nia Abebe Cleardesk · Cleardesk · 2466.00
- Tax Tracker Food cash 4 · Sefu Adebayo Cleardesk · Cleardesk · 2490.00

### Crew · Accra

Table `b0124_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Tax Tracker Food crew 1 · Amara Abebe Cleardesk · Cleardesk · 2429.00
- Tax Tracker Food crew 2 · Chika Adebayo Cleardesk · Cleardesk · 2453.00
- Tax Tracker Food crew 3 · Kwame Abebe Cleardesk · Cleardesk · 2477.00
- Tax Tracker Food crew 4 · Amina Adebayo Cleardesk · Cleardesk · 2501.00

### Suppliers · Tax Tracker Food

Table `b0124_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Tax Tracker Food supply 1 · Jelani Abebe Cleardesk · Cleardesk · 2440.00
- Tax Tracker Food supply 2 · Zuri Adebayo Cleardesk · Cleardesk · 2464.00
- Tax Tracker Food supply 3 · Kofi Abebe Cleardesk · Cleardesk · 2488.00
- Tax Tracker Food supply 4 · Ayo Adebayo Cleardesk · Cleardesk · 2512.00

### Diary · Cleardesk

Table `b0124_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Tax Tracker Food diary 1 · Imani Abebe Cleardesk · Cleardesk · 2451.00
- Tax Tracker Food diary 2 · Thabo Adebayo Cleardesk · Cleardesk · 2475.00
- Tax Tracker Food diary 3 · Nia Abebe Cleardesk · Cleardesk · 2499.00
- Tax Tracker Food diary 4 · Sefu Adebayo Cleardesk · Cleardesk · 2523.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cleardesk Owner | admin@example.com | password | Every book, settings, and users |
| Amara Abebe Cleardesk | manager@tax-tracker-food.test | password | Money, crew, and suppliers |
| Chika Adebayo Cleardesk | staff@tax-tracker-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tax Tracker Food**. The first sample already there is “Tax Tracker Food record 1 · Amara Abebe Cleardesk · Cleardesk”.
3. The lead checks **Money · Cleardesk** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Tax Tracker Food**.
5. The day closes with a line on **Diary · Cleardesk**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cleardesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cleardesk uses it for the desk assistant: draft a reply, summarize **Diary · Cleardesk**, or turn a restaurant note into a customer message in the language of Ghana.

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

Cleardesk uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `CLEA-0124`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tax Tracker Food stay readable in the local script. A post, a knowledge article, or a record title from **Tax Tracker Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cleardesk in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

