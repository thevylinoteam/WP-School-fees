# WP School Fees & Student Management

WordPress plugin foundation for student registration, fee structures, invoices, payment allocation and reporting.

**Status:** development release 0.2.0. The student, academic setup and fee-ledger foundations are under active development; this is not yet a complete school ERP or production-ready payment gateway integration.

## Included in this release

- Dedicated tables for academic sessions, classes/sections, students, fee heads, fee structures, invoices, invoice items, payments, allocations and audit events.
- Academic session management with a single current session, date validation and close/archive controls.
- Class and section management by academic year, optional seat capacity, and safe archive safeguards.
- Student-to-class assignment; the public registration form offers available active classes and prevents over-capacity submissions.
- Deterministic payment idempotency to prevent an identical payment retry from creating a second receipt.
- Public registration form via [wpsf_student_registration]. Public submissions are saved as pending for school review.
- WordPress admin dashboard with academic setup, student, fee-head, invoice and payment views.
- Admin entry forms for students, academic sessions, classes, invoices and payments.
- Admin fee-head creation.
- Authenticated REST API for reading and writing student, fee, invoice and payment records.
- School Fees Manager role and endpoint-specific capabilities.
- Invoice creation and payment allocation in database transactions.
- Student archival without deleting student or financial history.
- Deactivation and uninstall preserve school data.

## Requirements and installation

- WordPress 6.2+, PHP 7.4+, MySQL 5.7+ or MariaDB 10.3+ (InnoDB).
- HTTPS is required for remote integrations.
- Back up the school database before installing on a live site.

Upload the plugin ZIP through **WordPress → Plugins → Add New → Upload Plugin**, activate it, then open **School Fees** in wp-admin. First create an academic session and classes/sections under **Academic Setup**, then configure fee heads under **Fee Setup**. Place the shortcode `[wpsf_student_registration]` on the school's admission page. When active classes are configured, the public form offers available seats and uses the class master; otherwise it retains the manual class/year fallback. Public submissions appear as pending registrations.

## REST API: read and write

Base URL:

    https://YOUR-SCHOOL-DOMAIN/wp-json/wpsf/v1/

The API uses native WordPress REST authentication and capabilities. Create a dedicated integration user, assign the **School Fees Manager** role (or a narrower custom role), enable HTTPS, and generate an Application Password in that user's WordPress profile. Store credentials in a secret manager. Never expose them in browser JavaScript or commit them to source control.

Example read:

~~~bash
curl --user "$WPSF_USER:$WPSF_APP_PASSWORD" "https://YOUR-SCHOOL-DOMAIN/wp-json/wpsf/v1/students?status=active&page=1&per_page=20"
~~~

Example write:

~~~bash
curl --user "$WPSF_USER:$WPSF_APP_PASSWORD" -H "Content-Type: application/json" -X POST -d '{"first_name":"Aarav","last_name":"Sharma","class_name":"Class 5","section":"A","academic_year":"2026-27","guardian_name":"Ravi Sharma","guardian_phone":"9876543210"}' "https://YOUR-SCHOOL-DOMAIN/wp-json/wpsf/v1/students"
~~~

### Endpoint reference

| Method | Endpoint | Capability | Operation |
|---|---|---|---|
| GET | /students | wpsf_view_students | List, search and filter students |
| POST | /students | wpsf_manage_students | Create active student |
| GET | /students/{id} | wpsf_view_students | Read student |
| PATCH/PUT | /students/{id} | wpsf_manage_students | Update student |
| DELETE | /students/{id} | wpsf_manage_students | Archive student; no hard delete |
| GET/POST | /academic-sessions | wpsf_view_academics / wpsf_manage_academics | Read/create academic sessions |
| GET/PATCH/PUT/DELETE | /academic-sessions/{id} | wpsf_view_academics / wpsf_manage_academics | Read, update or close a session |
| GET/POST | /classes | wpsf_view_academics / wpsf_manage_academics | Read/create classes and sections |
| GET/PATCH/PUT/DELETE | /classes/{id} | wpsf_view_academics / wpsf_manage_academics | Read, update or archive a class |
| GET/POST | /fee-heads | wpsf_view_fees / wpsf_manage_fees | Read/create fee heads |
| GET/POST | /fee-structures | wpsf_view_fees / wpsf_manage_fees | Read/create class-year fee structures |
| GET/POST | /invoices | wpsf_view_invoices / wpsf_manage_invoices | Read/create invoices |
| GET | /invoices/{id} | wpsf_view_invoices | Read invoice and line items |
| GET/POST | /payments | wpsf_view_payments / wpsf_manage_payments | Read receipts / record payment |
| GET | /reports/summary | wpsf_view_reports | Summary totals |

List endpoints support page and per_page (maximum 100). Student filters: search, class_name, academic_year, status. Invoice filters: student_id, academic_year, status. Payment filters: student_id, from, to.

### Create invoice

POST /invoices

~~~json
{
  "student_id": 123,
  "academic_year": "2026-27",
  "issue_date": "2026-12-06",
  "due_date": "2026-12-20",
  "items": [
    { "fee_head_id": 1, "description": "Tuition fee", "amount": 2500.00 },
    { "fee_head_id": 2, "description": "Transport fee", "amount": 800.00 }
  ],
  "discount_amount": 0,
  "late_fee_amount": 0,
  "notes": "Term 1"
}
~~~

### Record payment

POST /payments

~~~json
{
  "student_id": 123,
  "payment_date": "2026-12-06",
  "amount": 1500.00,
  "method": "upi",
  "transaction_reference": "BANK-REFERENCE",
  "allocations": [
    { "invoice_id": 456, "amount": 1500.00 }
  ]
}
~~~

Payment allocation total must equal the payment amount. The API locks invoice rows while posting and rejects allocations above an invoice's outstanding balance. Payment, allocations and invoice balance updates commit or roll back together. An optional `idempotency_key` (8–64 safe characters) can be supplied by an integration; if omitted, the plugin derives a stable fingerprint from the student, date, amount, method and invoice allocations so identical retries are rejected. For two genuinely separate same-day cash payments with identical amounts and allocations, supply distinct idempotency keys or a unique cash reference.

## Security and limitations

- REST routes require WordPress authentication and capability checks. Student and guardian records are not exposed publicly through REST.
- The public form uses a WordPress nonce and honeypot; submissions remain pending for review. A production rollout should add rate limiting or CAPTCHA appropriate to the school's privacy requirements.
- Payment posting records a ledger entry; it does not charge a bank account or payment gateway.
- Do not store card numbers, CVVs, UPI PINs, bank passwords or gateway secrets in this plugin.
- Audit events store actor and operation metadata, not copies of full student records.
- Deleting through the API only archives the student. Deactivation and uninstall retain school data.

## Still to build and verify

1. Admin workflows to approve registrations, assign admission numbers, manage fee structures and generate invoices without API calls.
2. Receipt print/PDF, school details, configurable currency and receipt numbering.
3. Bulk student import/export, class promotion workflows and detailed reports.
4. Parent/student portal restricted to each family's own records.
5. Optional gateway-hosted checkout and verified webhooks.
6. Expanded automated functional, permission, security and concurrency tests.
7. Staging installation, schema migration, backup/restore and school acceptance tests.

Do not use this development foundation for production fee collection until the remaining workflows and the school's real data processes have been validated.

Development branch: feature/school-fees-plugin-foundation. GitHub Actions runs PHP syntax lint and a disposable WordPress/MySQL integration suite on pushes and pull requests.

Licensed under GPL-3.0-or-later. See LICENSE.
