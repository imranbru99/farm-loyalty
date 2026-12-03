# Quarrypost

Quarrypost's Farm Loyalty is the agriculture record: a customer, a job, a price, and the person who did the work.

![Dashboard of Quarrypost](docs/screenshots/dashboard.svg)

Farm Loyalty is the agriculture desk Quarrypost runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrypost
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0543`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrypost and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 643 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrypost uses Farm Loyalty to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0543`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrypost only.

## Books

### Farm Loyalty

Table `b0543_record`.

- **Member code** (`member_code`, string)
- **Points** (`points_balance`, int)
- **Joined** (`joined_on`, date)
- **Field note** (`field_note`, text)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Farm Loyalty record 1 · Hana Park Quarrypost · Quarrypost · 757.00
- Farm Loyalty record 2 · Kenji Kim Quarrypost · Quarrypost · 781.00
- Farm Loyalty record 3 · Mei Park Quarrypost · Quarrypost · 805.00
- Farm Loyalty record 4 · Sora Kim Quarrypost · Quarrypost · 829.00

### Accounts · Farm Loyalty

Table `b0543_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Farm Loyalty party 1 · Minh Park Quarrypost · Quarrypost · 768.00
- Farm Loyalty party 2 · Aya Kim Quarrypost · Quarrypost · 792.00
- Farm Loyalty party 3 · Wei Park Quarrypost · Quarrypost · 816.00
- Farm Loyalty party 4 · Haruto Kim Quarrypost · Quarrypost · 840.00

### Money · Quarrypost

Table `b0543_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Farm Loyalty cash 1 · Linh Park Quarrypost · Quarrypost · 779.00
- Farm Loyalty cash 2 · Jiwoo Kim Quarrypost · Quarrypost · 803.00
- Farm Loyalty cash 3 · An Park Quarrypost · Quarrypost · 827.00
- Farm Loyalty cash 4 · Riku Kim Quarrypost · Quarrypost · 851.00

### Crew · Shanghai

Table `b0543_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Farm Loyalty crew 1 · Hana Park Quarrypost · Quarrypost · 790.00
- Farm Loyalty crew 2 · Kenji Kim Quarrypost · Quarrypost · 814.00
- Farm Loyalty crew 3 · Mei Park Quarrypost · Quarrypost · 838.00
- Farm Loyalty crew 4 · Sora Kim Quarrypost · Quarrypost · 862.00

### Suppliers · Farm Loyalty

Table `b0543_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Farm Loyalty supply 1 · Minh Park Quarrypost · Quarrypost · 801.00
- Farm Loyalty supply 2 · Aya Kim Quarrypost · Quarrypost · 825.00
- Farm Loyalty supply 3 · Wei Park Quarrypost · Quarrypost · 849.00
- Farm Loyalty supply 4 · Haruto Kim Quarrypost · Quarrypost · 873.00

### Diary · Quarrypost

Table `b0543_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Farm Loyalty diary 1 · Linh Park Quarrypost · Quarrypost · 812.00
- Farm Loyalty diary 2 · Jiwoo Kim Quarrypost · Quarrypost · 836.00
- Farm Loyalty diary 3 · An Park Quarrypost · Quarrypost · 860.00
- Farm Loyalty diary 4 · Riku Kim Quarrypost · Quarrypost · 884.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrypost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Quarrypost | manager@farm-loyalty.test | password | Money, crew, and suppliers |
| Kenji Kim Quarrypost | staff@farm-loyalty.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Loyalty**. The first sample already there is “Farm Loyalty record 1 · Hana Park Quarrypost · Quarrypost”.
3. The lead checks **Money · Quarrypost** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Farm Loyalty**.
5. The day closes with a line on **Diary · Quarrypost**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrypost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrypost uses it for the desk assistant: draft a reply, summarize **Diary · Quarrypost**, or turn a agriculture note into a customer message in the language of China.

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

Quarrypost uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `QUAR-0543`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Loyalty stay readable in the local script. A post, a knowledge article, or a record title from **Farm Loyalty** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrypost in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

