# MoneyBeing — Loan Eligibility & Lead Management Module

A Laravel-based backend and admin portal that captures loan-application leads, scores them against a **database-driven Business Rule Engine (BRE)**, and gives an admin team a dashboard to review, filter, and export the results.

> Built for the MoneyBeing PHP Laravel Full Stack Intern Assessment.

---

## ✅ Assessment Coverage

| Module | Requirement | Status |
|---|---|---|
| 1 | Customer loan application form (validated) | Done — `resources/views/welcome.blade.php` |
| 2 | Credit score integration | Done — **mocked** (see [Credit Score Note](#credit-score-note)) |
| 3 | DB-driven Business Rule Engine | Done — no hardcoded rules, see [BRE](#business-rule-engine) |
| 4 | Admin login + dashboard metrics | Done — Sanctum token auth |
| 5 | Lead management (search/filter/pagination) | Done — `GET /api/leads` |
| 6 | BRE rule management (CRUD) | Done — `/api/rules` |
| 7 | REST API — `POST /api/leads` | Done |
| 8 | Duplicate lead validation | Done — unique `mobile_number` check |
| Bonus | CSV export | Done — `GET /api/leads/export` |
| Bonus | Docker setup | Done — `docker-compose.yml` |
| Bonus | Postman collection | Done — `moneybeing_collection.json` |
| Bonus | Swagger / API docs, Unit tests, Role-based auth | **Not implemented** — see [Roadmap](#not-done--roadmap) |

I'd rather list what's genuinely finished than claim bonus points I haven't earned — the table above is accurate as of this commit.

---

## 🚀 Key Features

- **Dynamic Business Rule Engine** — evaluates Age, Income, Credit Score, and Loan-to-Value Ratio against rules stored in the `business_rules` table. Adding, editing, or deleting a rule from the admin panel changes eligibility outcomes immediately, with zero code deployment.
- **Lead capture API** — `POST /api/leads` validates input, fetches a credit score, runs the BRE, persists the lead, and returns a structured JSON response in one call.
- **Duplicate protection** — a second submission with an existing mobile number is rejected with `"Lead already exists"` instead of creating a duplicate row.
- **Admin dashboard** — total leads, eligible/rejected counts, and average credit score, plus a searchable, filterable, paginated lead table.
- **CSV export** — one-click export of all leads for offline reporting.
- **Dockerized** — app (PHP-FPM), Nginx, and MySQL each run in their own container via `docker-compose`.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | Blade, Bootstrap 5, vanilla JS |
| Auth | Laravel Sanctum (token-based) |
| Database | MySQL 8.0 |
| Infra | Docker & Docker Compose (Nginx + PHP-FPM + MySQL) |

---

## 🏗️ Architecture Highlights

- **Service pattern** — `CreditScoreService` and `BusinessRuleEngineService` sit outside the controllers so `LeadController` stays thin and both services are independently testable/reusable.
- **Safe rule evaluation, not `eval()`** — the BRE reads `field_to_check`, `operator`, and `value` from the database and resolves the operator through an explicit `switch` (`>=`, `<=`, `>`, `<`, `==`). This keeps rule configuration fully dynamic without executing arbitrary PHP strings from the database, which is what a naive "dynamic PHP evaluation" implementation would otherwise risk.
- **Derived context fields** — age (from date of birth) and loan-to-value ratio (`loan_amount_required / property_value`) are computed once per request and injected into the same context array the DB rules check against, so new rules can target either raw input fields or derived ones without touching the engine.
- **Token-protected admin surface** — `/api/leads` (read), `/api/rules` (CRUD), and the CSV export all sit behind `auth:sanctum`; only `POST /api/login` and `POST /api/leads` (public lead submission) are open.

### Credit Score Note

The assessment allows a mocked score if a free bureau API isn't used — `CreditScoreService::fetchScore()` returns a random value between 550–850 rather than calling a real bureau, since genuine CIBIL-equivalent APIs require paid/KYC'd access. This is intentional and disclosed here per the assessment instructions, and the mock sits behind the same service interface a real integration would use, so swapping it out later is a one-file change.

---

## 📊 Database Schema (summary)

- **`leads`** — customer + loan details, `credit_score`, `bre_status`, unique `mobile_number`.
- **`business_rules`** — `rule_name`, `field_to_check`, `operator`, `value` — the entire BRE configuration lives here, nothing in code.
- **`users`** — admin accounts, authenticated via Sanctum.

Migrations and seeders (`AdminUserSeeder`, `BusinessRuleSeeder`) are included, so `migrate --seed` gives you a working admin account and a realistic starter rule set (min/max age, min income, min credit score, max loan-to-value).

---

## 🐳 Quick Start (Docker — recommended)

```bash
git clone https://github.com/ankitdoi-coder/Fintech-Lead-Manager---PHP.git
cd Fintech-Lead-Manager---PHP
cp .env.example .env
docker-compose up -d --build
docker exec -it moneybeing_app php artisan key:generate
docker exec -it moneybeing_app php artisan migrate --seed
```

Visit the app at **http://localhost:8000** and the admin panel at **http://localhost:8000/admin**.

> Note: `docker-compose.yml` provisions MySQL on host port `3307` with database `fintech_lead_manager`. Set these values in `.env` (`DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_PORT=3306`, `DB_DATABASE=fintech_lead_manager`, `DB_USERNAME=root`, `DB_PASSWORD=root`) before running migrations — the shipped `.env.example` defaults to SQLite, which is fine for local (non-Docker) setup but not for the Docker stack.

## 💻 Local Setup (without Docker)

```bash
composer install
cp .env.example .env
php artisan key:generate
# update DB_* in .env for your local MySQL instance
php artisan migrate --seed
php artisan serve
```

---

## 📁 API Reference

Base URL: `http://localhost:8000/api`

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/login` | — | Admin login, returns a Sanctum bearer token |
| POST | `/leads` | — | Submit a loan application (public form / API) |
| GET | `/leads` | Bearer token | List leads — supports `?search=` and `?bre_status=` |
| GET | `/leads/export` | Bearer token | Download all leads as CSV |
| GET | `/rules` | Bearer token | List BRE rules |
| POST | `/rules` | Bearer token | Create a BRE rule |
| PUT | `/rules/{id}` | Bearer token | Update a BRE rule |
| DELETE | `/rules/{id}` | Bearer token | Delete a BRE rule |

**Example — `POST /api/leads`**

```json
{
  "status": "success",
  "message": "Lead successfully submitted.",
  "lead_id": 101,
  "credit_score": 742,
  "bre_status": "Eligible",
  "rejection_reasons": []
}
```

Import `moneybeing_collection.json` into Postman to exercise every endpoint above, including the login flow that auto-populates the bearer token for the protected requests.

---

## 👤 Default Admin Credentials

- **Email:** `admin@moneybeing.com`
- **Password:** `password123`

(seeded by `AdminUserSeeder` — change or remove before any real deployment)



---



## 📸 Application Screenshots

### Customer Interface (Responsive Design)
| Welcome Page (Desktop) | Lead Form (Desktop) |
| :---: | :---: |
| <img src="ScreenShots/welcomepage.jpg" alt="Welcome Page" width="500"> | <img src="ScreenShots/leadform_mobile.jpg" alt="Lead Form Mobile" width="250"> |

|  | Welcome Page (Mobile) | 
| :---: | :---: |
| <img src="ScreenShots/leadform.jpg" alt="Lead Form" width="500"> | <img src="ScreenShots/welcomepage_Mobile.jpg" alt="Welcome Page Mobile" width="250"> |

### Admin Portal & Business Rule Engine (BRE)
| Admin Login | Admin Dashboard Metrics |
| :---: | :---: |
| <img src="ScreenShots/adminLogin.jpg" alt="Admin Login" width="450"> | <img src="ScreenShots/AdminPanel.jpg" alt="Admin Dashboard" width="450"> |

| BRE Rule Management | BRE Dashboard (Laptop View) |
| :---: | :---: |
| <img src="ScreenShots/BRE.jpg" alt="BRE Configuration" width="450"> | <img src="ScreenShots/BRE_laptop.jpg" alt="BRE Laptop View" width="450"> |



## 🎥 Submission Checklist

- [✔] GitHub repository
- [✔] SQL database dump (`database_dump.sql`)
- [✔] `README.md` with setup instructions
- [✔] Postman collection (`moneybeing_collection.json`)
- [✔] 3–5 minute screen recording (architecture, BRE, credit score integration, workflow)