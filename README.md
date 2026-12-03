# Goldenhouse

Open Goldenhouse when the plant in Osaka needs Barcode Manufacturing handled beside payroll, vendors, and the week's cash.

![Dashboard of Goldenhouse](docs/screenshots/dashboard.svg)

Barcode Manufacturing is the manufacturing desk Goldenhouse runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Goldenhouse
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GOLD-0173`
- Three roles: owner, lead, and floor
- Sample rows that name Goldenhouse and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 273 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Goldenhouse uses Barcode Manufacturing to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GOLD-0173`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Goldenhouse only.

## Books

### Barcode Manufacturing

Table `b0173_record`.

- **Barcode** (`barcode_value`, string)
- **Symbology** (`symbology`, select)
- **Labels** (`label_count`, int)
- **Machine** (`machine_code`, string)
- **Unit cost** (`unit_cost`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Barcode Manufacturing record 1 · Hana Park Goldenhouse · Goldenhouse · 3327.00
- Barcode Manufacturing record 2 · Kenji Kim Goldenhouse · Goldenhouse · 3351.00
- Barcode Manufacturing record 3 · Mei Park Goldenhouse · Goldenhouse · 3375.00
- Barcode Manufacturing record 4 · Sora Kim Goldenhouse · Goldenhouse · 3399.00

### Accounts · Barcode Manufacturing

Table `b0173_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Barcode Manufacturing party 1 · Minh Park Goldenhouse · Goldenhouse · 3338.00
- Barcode Manufacturing party 2 · Aya Kim Goldenhouse · Goldenhouse · 3362.00
- Barcode Manufacturing party 3 · Wei Park Goldenhouse · Goldenhouse · 3386.00
- Barcode Manufacturing party 4 · Haruto Kim Goldenhouse · Goldenhouse · 3410.00

### Money · Goldenhouse

Table `b0173_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Barcode Manufacturing cash 1 · Linh Park Goldenhouse · Goldenhouse · 3349.00
- Barcode Manufacturing cash 2 · Jiwoo Kim Goldenhouse · Goldenhouse · 3373.00
- Barcode Manufacturing cash 3 · An Park Goldenhouse · Goldenhouse · 3397.00
- Barcode Manufacturing cash 4 · Riku Kim Goldenhouse · Goldenhouse · 3421.00

### Crew · Osaka

Table `b0173_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Barcode Manufacturing crew 1 · Hana Park Goldenhouse · Goldenhouse · 3360.00
- Barcode Manufacturing crew 2 · Kenji Kim Goldenhouse · Goldenhouse · 3384.00
- Barcode Manufacturing crew 3 · Mei Park Goldenhouse · Goldenhouse · 3408.00
- Barcode Manufacturing crew 4 · Sora Kim Goldenhouse · Goldenhouse · 3432.00

### Suppliers · Barcode Manufacturing

Table `b0173_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Barcode Manufacturing supply 1 · Minh Park Goldenhouse · Goldenhouse · 3371.00
- Barcode Manufacturing supply 2 · Aya Kim Goldenhouse · Goldenhouse · 3395.00
- Barcode Manufacturing supply 3 · Wei Park Goldenhouse · Goldenhouse · 3419.00
- Barcode Manufacturing supply 4 · Haruto Kim Goldenhouse · Goldenhouse · 3443.00

### Diary · Goldenhouse

Table `b0173_diary`.

- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Barcode Manufacturing diary 1 · Linh Park Goldenhouse · Goldenhouse · 3382.00
- Barcode Manufacturing diary 2 · Jiwoo Kim Goldenhouse · Goldenhouse · 3406.00
- Barcode Manufacturing diary 3 · An Park Goldenhouse · Goldenhouse · 3430.00
- Barcode Manufacturing diary 4 · Riku Kim Goldenhouse · Goldenhouse · 3454.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Goldenhouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Goldenhouse | manager@barcode-manufacturing.test | password | Money, crew, and suppliers |
| Kenji Kim Goldenhouse | staff@barcode-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Barcode Manufacturing**. The first sample already there is “Barcode Manufacturing record 1 · Hana Park Goldenhouse · Goldenhouse”.
3. The lead checks **Money · Goldenhouse** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Barcode Manufacturing**.
5. The day closes with a line on **Diary · Goldenhouse**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Goldenhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Goldenhouse uses it for the desk assistant: draft a reply, summarize **Diary · Goldenhouse**, or turn a manufacturing note into a customer message in the language of Japan.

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

Goldenhouse uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `GOLD-0173`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Barcode Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Barcode Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Goldenhouse in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

