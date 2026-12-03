# Civicbarn

For automotive in Accra, Civicbarn uses Garage Event Planner instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Civicbarn](docs/screenshots/dashboard.svg)

Garage Event Planner is the automotive desk Civicbarn runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicbarn
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0768`
- Three roles: owner, lead, and floor
- Sample rows that name Civicbarn and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 868 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicbarn uses Garage Event Planner to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0768`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicbarn only.

## Books

### Garage Event Planner

Table `b0768_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Garage Event Planner record 1 · Amara Bello Civicbarn · Civicbarn · 232.00
- Garage Event Planner record 2 · Chika Diallo Civicbarn · Civicbarn · 256.00
- Garage Event Planner record 3 · Kwame Bello Civicbarn · Civicbarn · 280.00
- Garage Event Planner record 4 · Amina Diallo Civicbarn · Civicbarn · 304.00

### Accounts · Garage Event Planner

Table `b0768_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Garage Event Planner party 1 · Jelani Bello Civicbarn · Civicbarn · 243.00
- Garage Event Planner party 2 · Zuri Diallo Civicbarn · Civicbarn · 267.00
- Garage Event Planner party 3 · Kofi Bello Civicbarn · Civicbarn · 291.00
- Garage Event Planner party 4 · Ayo Diallo Civicbarn · Civicbarn · 315.00

### Money · Civicbarn

Table `b0768_cash`.

- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Garage Event Planner cash 1 · Imani Bello Civicbarn · Civicbarn · 254.00
- Garage Event Planner cash 2 · Thabo Diallo Civicbarn · Civicbarn · 278.00
- Garage Event Planner cash 3 · Nia Bello Civicbarn · Civicbarn · 302.00
- Garage Event Planner cash 4 · Sefu Diallo Civicbarn · Civicbarn · 326.00

### Crew · Accra

Table `b0768_crew`.

- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Garage Event Planner crew 1 · Amara Bello Civicbarn · Civicbarn · 265.00
- Garage Event Planner crew 2 · Chika Diallo Civicbarn · Civicbarn · 289.00
- Garage Event Planner crew 3 · Kwame Bello Civicbarn · Civicbarn · 313.00
- Garage Event Planner crew 4 · Amina Diallo Civicbarn · Civicbarn · 337.00

### Suppliers · Garage Event Planner

Table `b0768_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Garage Event Planner supply 1 · Jelani Bello Civicbarn · Civicbarn · 276.00
- Garage Event Planner supply 2 · Zuri Diallo Civicbarn · Civicbarn · 300.00
- Garage Event Planner supply 3 · Kofi Bello Civicbarn · Civicbarn · 324.00
- Garage Event Planner supply 4 · Ayo Diallo Civicbarn · Civicbarn · 348.00

### Diary · Civicbarn

Table `b0768_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Event Planner diary 1 · Imani Bello Civicbarn · Civicbarn · 287.00
- Garage Event Planner diary 2 · Thabo Diallo Civicbarn · Civicbarn · 311.00
- Garage Event Planner diary 3 · Nia Bello Civicbarn · Civicbarn · 335.00
- Garage Event Planner diary 4 · Sefu Diallo Civicbarn · Civicbarn · 359.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicbarn Owner | admin@example.com | password | Every book, settings, and users |
| Amara Bello Civicbarn | manager@garage-event-planner.test | password | Money, crew, and suppliers |
| Chika Diallo Civicbarn | staff@garage-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Event Planner**. The first sample already there is “Garage Event Planner record 1 · Amara Bello Civicbarn · Civicbarn”.
3. The lead checks **Money · Civicbarn** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Garage Event Planner**.
5. The day closes with a line on **Diary · Civicbarn**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicbarn uses it for the desk assistant: draft a reply, summarize **Diary · Civicbarn**, or turn a automotive note into a customer message in the language of Ghana.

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

Civicbarn uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `CIVI-0768`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Garage Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicbarn in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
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

