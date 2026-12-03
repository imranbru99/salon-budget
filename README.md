# Orchardfield

Orchardfield keeps Salon Budget on one screen so a salon and wellness team in Dhaka can see jobs, stock, and cash together.

![Dashboard of Orchardfield](docs/screenshots/dashboard.svg)

Salon Budget is the salon and wellness desk Orchardfield runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardfield
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0691`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardfield and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 791 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardfield uses Salon Budget to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0691`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardfield only.

## Books

### Salon Budget

Table `b0691_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Price** (`service_price`, decimal)
- **Budget name** (`budget_name`, string)
- **Variance** (`variance_amt`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Salon Budget record 1 · Amina Rahman Orchardfield · Orchardfield · 3569.00
- Salon Budget record 2 · Yusuf Khan Orchardfield · Orchardfield · 3593.00
- Salon Budget record 3 · Noor Rahman Orchardfield · Orchardfield · 3617.00
- Salon Budget record 4 · Farid Khan Orchardfield · Orchardfield · 3641.00

### Accounts · Salon Budget

Table `b0691_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Salon Budget party 1 · Hana Rahman Orchardfield · Orchardfield · 3580.00
- Salon Budget party 2 · Imran Khan Orchardfield · Orchardfield · 3604.00
- Salon Budget party 3 · Sadia Rahman Orchardfield · Orchardfield · 3628.00
- Salon Budget party 4 · Rahim Khan Orchardfield · Orchardfield · 3652.00

### Money · Orchardfield

Table `b0691_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Salon Budget cash 1 · Lamia Rahman Orchardfield · Orchardfield · 3591.00
- Salon Budget cash 2 · Kabir Khan Orchardfield · Orchardfield · 3615.00
- Salon Budget cash 3 · Nusrat Rahman Orchardfield · Orchardfield · 3639.00
- Salon Budget cash 4 · Tariq Khan Orchardfield · Orchardfield · 3663.00

### Crew · Dhaka

Table `b0691_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Salon Budget crew 1 · Amina Rahman Orchardfield · Orchardfield · 3602.00
- Salon Budget crew 2 · Yusuf Khan Orchardfield · Orchardfield · 3626.00
- Salon Budget crew 3 · Noor Rahman Orchardfield · Orchardfield · 3650.00
- Salon Budget crew 4 · Farid Khan Orchardfield · Orchardfield · 3674.00

### Suppliers · Salon Budget

Table `b0691_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Salon Budget supply 1 · Hana Rahman Orchardfield · Orchardfield · 3613.00
- Salon Budget supply 2 · Imran Khan Orchardfield · Orchardfield · 3637.00
- Salon Budget supply 3 · Sadia Rahman Orchardfield · Orchardfield · 3661.00
- Salon Budget supply 4 · Rahim Khan Orchardfield · Orchardfield · 3685.00

### Diary · Orchardfield

Table `b0691_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Salon Budget diary 1 · Lamia Rahman Orchardfield · Orchardfield · 3624.00
- Salon Budget diary 2 · Kabir Khan Orchardfield · Orchardfield · 3648.00
- Salon Budget diary 3 · Nusrat Rahman Orchardfield · Orchardfield · 3672.00
- Salon Budget diary 4 · Tariq Khan Orchardfield · Orchardfield · 3696.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardfield Owner | admin@example.com | password | Every book, settings, and users |
| Amina Rahman Orchardfield | manager@salon-budget.test | password | Money, crew, and suppliers |
| Yusuf Khan Orchardfield | staff@salon-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Budget**. The first sample already there is “Salon Budget record 1 · Amina Rahman Orchardfield · Orchardfield”.
3. The lead checks **Money · Orchardfield** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Salon Budget**.
5. The day closes with a line on **Diary · Orchardfield**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardfield uses it for the desk assistant: draft a reply, summarize **Diary · Orchardfield**, or turn a salon and wellness note into a customer message in the language of Bangladesh.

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

Orchardfield uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `ORCH-0691`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Budget stay readable in the local script. A post, a knowledge article, or a record title from **Salon Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardfield in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

