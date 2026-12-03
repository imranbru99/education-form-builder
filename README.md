# Kindredroom

For education in Mexico City, Kindredroom uses Education Form Builder instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Kindredroom](docs/screenshots/dashboard.svg)

Education Form Builder is the education desk Kindredroom runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredroom
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0376`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredroom and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 476 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredroom uses Education Form Builder to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0376`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredroom only.

## Books

### Education Form Builder

Table `b0376_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Class note** (`class_note`, text)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Education Form Builder record 1 · Mateo Pereira Kindredroom · Kindredroom · 2384.00
- Education Form Builder record 2 · Sofia Silva Kindredroom · Kindredroom · 2408.00
- Education Form Builder record 3 · Camila Pereira Kindredroom · Kindredroom · 2432.00
- Education Form Builder record 4 · Andre Silva Kindredroom · Kindredroom · 2456.00

### Accounts · Education Form Builder

Table `b0376_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Active** (`active_student`, bool)
- **Open balance** (`open_balance`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Education Form Builder party 1 · Lucia Pereira Kindredroom · Kindredroom · 2395.00
- Education Form Builder party 2 · Diego Silva Kindredroom · Kindredroom · 2419.00
- Education Form Builder party 3 · Valentina Pereira Kindredroom · Kindredroom · 2443.00
- Education Form Builder party 4 · Noah Silva Kindredroom · Kindredroom · 2467.00

### Money · Kindredroom

Table `b0376_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Education Form Builder cash 1 · Isabella Pereira Kindredroom · Kindredroom · 2406.00
- Education Form Builder cash 2 · Leo Silva Kindredroom · Kindredroom · 2430.00
- Education Form Builder cash 3 · Maya Pereira Kindredroom · Kindredroom · 2454.00
- Education Form Builder cash 4 · Owen Silva Kindredroom · Kindredroom · 2478.00

### Crew · Mexico City

Table `b0376_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Education Form Builder crew 1 · Mateo Pereira Kindredroom · Kindredroom · 2417.00
- Education Form Builder crew 2 · Sofia Silva Kindredroom · Kindredroom · 2441.00
- Education Form Builder crew 3 · Camila Pereira Kindredroom · Kindredroom · 2465.00
- Education Form Builder crew 4 · Andre Silva Kindredroom · Kindredroom · 2489.00

### Suppliers · Education Form Builder

Table `b0376_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Education Form Builder supply 1 · Lucia Pereira Kindredroom · Kindredroom · 2428.00
- Education Form Builder supply 2 · Diego Silva Kindredroom · Kindredroom · 2452.00
- Education Form Builder supply 3 · Valentina Pereira Kindredroom · Kindredroom · 2476.00
- Education Form Builder supply 4 · Noah Silva Kindredroom · Kindredroom · 2500.00

### Diary · Kindredroom

Table `b0376_diary`.

- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Education Form Builder diary 1 · Isabella Pereira Kindredroom · Kindredroom · 2439.00
- Education Form Builder diary 2 · Leo Silva Kindredroom · Kindredroom · 2463.00
- Education Form Builder diary 3 · Maya Pereira Kindredroom · Kindredroom · 2487.00
- Education Form Builder diary 4 · Owen Silva Kindredroom · Kindredroom · 2511.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredroom Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Kindredroom | manager@education-form-builder.test | password | Money, crew, and suppliers |
| Sofia Silva Kindredroom | staff@education-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Education Form Builder**. The first sample already there is “Education Form Builder record 1 · Mateo Pereira Kindredroom · Kindredroom”.
3. The lead checks **Money · Kindredroom** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Education Form Builder**.
5. The day closes with a line on **Diary · Kindredroom**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredroom uses it for the desk assistant: draft a reply, summarize **Diary · Kindredroom**, or turn a education note into a customer message in the language of Mexico.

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

Kindredroom uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `KIND-0376`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Education Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Education Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredroom in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

