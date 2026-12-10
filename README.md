# Payment Management System API

A Laravel REST API for tracking payments by control number, reconciling them against bank or mobile-money references, reporting revenue, and keeping an audit trail of every change.

---

## 🚀 Features

- **Token authentication** with Laravel Sanctum: register, login, logout, current user
- **Role-based access**: any signed-in user can view and create payments; only **admins** can change a payment's status or reconcile it
- **Payment management**: create, list, view and update payments, each tied to a unique control number
- **Search & pagination**: search by control number, filter by status, 20 results per page
- **Status lifecycle**: `PENDING → PAID / FAILED / REVERSED`; marking a payment `PAID` stamps `paid_at`
- **Reconciliation**: compare an external (bank / MNO) amount with the recorded amount and store whether it matched
- **Reports**: total paid revenue for a day or a month
- **Audit trail**: every update and reconciliation is stored with the user, action, and old and new values

---

## 🛠️ Tech Stack

- Laravel 12 · PHP 8.2+
- MySQL (SQLite also works for local testing)
- Laravel Sanctum (API tokens)
- REST API (JSON)

---

## ⚙️ Installation

```bash
git clone https://github.com/MwagaJr/payment-management-system.git
cd payment-management-system

composer install
cp .env.example .env
php artisan key:generate
```

Set your database credentials in `.env`, then:

```bash
php artisan migrate --seed
php artisan serve
```

The API runs at `http://127.0.0.1:8000/api`.

---

## 👨‍💻 Demo Accounts (created by the seeder)

| Role  | Email          | Password |
|-------|----------------|----------|
| Admin | admin@test.com | 12345678 |
| User  | user@test.com  | 12345678 |

The seeder also adds three sample payments.

---

## 🔐 Authentication

```
POST /api/register   { name, email, password }        → user + token
POST /api/login      { email, password }               → user + token
GET  /api/me                                           → current user
POST /api/logout                                       → revokes the current token
```

Send the token on every other request:

```
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```

New registrations get the `user` role. Admins come from the seeder (or can be promoted in the database).

---

## 💳 Endpoints

| Method | Endpoint                        | Who        | Description |
|--------|---------------------------------|------------|-------------|
| GET    | `/api/payments`                 | any user   | List payments. Query: `control_no` (partial match), `status` |
| POST   | `/api/payments`                 | any user   | Create a payment: `control_no` (unique), `amount`, `payer_name`, `payer_phone` |
| GET    | `/api/payments/{id}`            | any user   | Payment details |
| PUT    | `/api/payments/{id}`            | admin      | Update `status`, `amount`, `payer_name`, `payer_phone` (audit-logged) |
| POST   | `/api/payments/{id}/reconcile`  | admin      | Body: `external_ref`, `external_amount` → returns `matched` (audit-logged) |
| GET    | `/api/reports/daily`            | any user   | Total PAID for `?date=YYYY-MM-DD` (default today) |
| GET    | `/api/reports/monthly`          | any user   | Total PAID for `?month=YYYY-MM` (default this month) |

---

## 📊 Sample Responses

**Payment list**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "control_no": "991100000001",
      "amount": "150000.00",
      "status": "PAID",
      "payer_name": "Asha Juma",
      "paid_at": "2026-02-06 10:12:44"
    }
  ],
  "per_page": 20,
  "total": 1
}
```

**Reconciliation**

```json
{
  "payment": { "id": 1, "control_no": "991100000001", "amount": "150000.00", "status": "PAID" },
  "reconciliation": { "external_ref": "BANK-REF-1", "external_amount": "150000.00", "matched": true },
  "matched": true
}
```

---

## 🗂️ Data Model

- **payments**: control_no (unique), amount, status, payer_name, payer_phone, paid_at
- **reconciliations**: payment_id, external_ref, external_amount, matched, reconciled_at
- **audit_logs**: user_id, action, entity, entity_id, old_data, new_data

---

## 🧭 Planned

- Swagger / OpenAPI documentation
- Automated feature tests
- Admin endpoint for managing user roles

---

## 📌 Author

Alex Mwaga, Full-Stack Developer (Laravel, React, Angular, Spring Boot)
📧 alexmwaga17@gmail.com · 🌍 Tanzania · 💼 Available for remote work
