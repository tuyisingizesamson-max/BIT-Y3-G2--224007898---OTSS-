# Online Tailoring Service System

A PHP and MySQL application for customer garment requests, tailor assignments, measurement notes and delivery tracking. The database uses four entities: users, tailors, customers and orders.

## Requirements

- XAMPP with Apache, PHP 7.4+ and MySQL/MariaDB
- PDO MySQL enabled in PHP

## Installation

1. Copy the project into `C:\xampp\htdocs\OnlineTailoringServiceSystem`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Import `database/schema.sql` in phpMyAdmin to create the `onlinetailoringservicesystem` database and its four tables. Run `database/seed.sql` afterward; it intentionally adds no demo users or passwords. These scripts define a fresh database and are not migrations for an existing database. To remove the eight old numeric measurement columns from an existing customer table, run `database/migrations/2026-11-24-remove-customer-measurement-columns.sql` once. It leaves the optional `measurements` notes field intact.
4. Review `config/config.php`. The defaults match a local XAMPP installation with MySQL on localhost and the `root` account without a password. Keep any non-local credentials outside the public directory and do not commit them. Business contact details have defaults and can be overridden with `TAILORING_BUSINESS_NAME`, `TAILORING_BUSINESS_EMAIL`, `TAILORING_BUSINESS_PHONE`, `TAILORING_BUSINESS_ADDRESS`, `TAILORING_BUSINESS_WORKING_HOURS` and `TAILORING_BUSINESS_WHATSAPP_URL`.
5. On a fresh database, create the first administrator from a terminal:

   ```text
   cd C:\xampp\htdocs\OnlineTailoringServiceSystem
   C:\xampp\php\php.exe tools\create_admin.php admin admin@example.test
   ```

   Enter an administrator password of at least 12 characters with uppercase and lowercase letters, a number and a symbol. Do not use the example email for a real deployment.
6. Open `http://localhost/OnlineTailoringServiceSystem/public/`.
7. Customers can self-register. Administrators create tailor accounts from **Users**.

`database/seed.sql` intentionally contains no hard-coded demo accounts or passwords. The CLI script creates a password hash at setup time.

## Database entities

- **users:** `user_id`, `username`, `email`, `password_hash`, `role`, `created_at`.
- **tailors:** `tailor_id`, `full_name`, `phone`, `specialization`.
- **customers:** `customer_id`, `full_name`, `phone`, `measurements` (optional fit notes).
- **orders:** `order_id`, `customer_id`, `tailor_id`, `garment_type`, `amount`, `due_date`, `status`.

Customer and tailor profiles use the corresponding role account's ID as their primary key, with a foreign key to `users`. Orders reference a customer and, once assigned, a tailor. Fit notes are stored as text on the customer profile; the separate chest, waist, hip, shoulder, sleeve length, arm length, neck and trouser length columns are not used by the application.

## Roles and workflows

- **Customer:** maintain contact details and measurement notes in centimetres, submit a garment request, view only their own orders, and cancel a request before work starts.
- **Tailor:** view only assigned orders and the associated customer contact details/measurements; move an assigned job to In Progress and then Completed.
- **Administrator:** create administrator, customer and tailor accounts from **Users**, manage profiles and all orders; create/assign orders, confirm amounts, and set any order directly to a status when needed. A tailor must be assigned before setting an order to Assigned; setting an order back to Pending clears its tailor assignment. The dashboard shows totals for every order status, with links to the matching orders. The initial administrator is created through the CLI setup script.
- Administrators can sign in and open **Home** using the logo to add JPG, PNG or WebP photos (up to 5 MB) to the homepage gallery. Uploaded images are stored in `public/assets/images/gallery`.

All roles use the same sign-in page and are redirected to their role-specific dashboard. Public registration creates customer accounts only; administrators create staff accounts from the protected **Users** page.

The order amount is a price quote only. This version does not record payment status or process online payments.

Order states are `Pending`, `Assigned`, `In Progress`, `Completed`, `Delivered` and `Cancelled`. Administrators can move an order directly between any of these states. Customers can cancel their own Pending or Assigned requests; assigned tailors can move work from Assigned to In Progress and from In Progress to Completed. Current status is shown in each customer's order list and order-tracking details. Permanent deletion is avoided for order-linked records to preserve history.

## Security included

- Password hashes, regenerated login sessions and role checks on protected pages/actions
- PDO prepared statements, output escaping and CSRF validation for state-changing forms
- Server-side checks for record ownership, measurements, due dates and order transitions
- Administrator-only customer live search at `public/api/customers/search.php`
- Safe user-facing database error page with technical errors written to the PHP error log
- Apache access restrictions for application source, configuration, SQL and documentation folders

For production, configure HTTPS, replace the local database credentials, disable public error display, and configure PHP/Apache logging and backups.

## Verification checklist

After setup, verify each manually in a browser:

1. Register a customer, then try registering the same email again.
2. Sign in with a wrong password and confirm the message does not reveal which field was wrong.
3. Open an admin page while signed in as a customer; access must be denied.
4. Save measurements and check the values persist after reload.
5. Submit an order with a past due date (it must be rejected) and then submit a valid order.
6. Confirm the new order starts Pending and the customer can only see their own order.
7. As admin, confirm an amount and assign a tailor.
8. As admin, set the order directly to In Progress, Completed and Delivered; after each change, verify the customer sees the updated status. Set it back to Pending and confirm the tailor assignment is cleared; an unassigned order must not be set to Assigned.
9. As an assigned tailor, verify the order can advance from Assigned to In Progress and then Completed, but cannot skip directly to Delivered.
10. Try opening the same order as a different tailor; access must be denied.
11. As admin, search customers using two or more characters; verify the JSON results render without a page reload.
12. Submit a state-changing form without a valid CSRF token; the request must be rejected.
13. Enter text such as `<script>` in a profile field and confirm it is displayed as text.

## Project layout

- `app/Core` - database, session, authentication and CSRF helpers
- `app/Models` - PDO data access for the four core entities
- `app/controllers` - authentication flow
- `app/Views/layouts` - shared page shell
- `public` - browser entry points, assets and JSON endpoint
- `database` - schema, seed note and administrator setup script
- ##### TEST CASES OF PASSED PATH ANF FAILED PATH #####
- <img width="720" height="470" alt="Screenshot 2026-11-25 173224" src="https://github.com/user-attachments/assets/d4d15b6c-34d1-4cb0-b388-acdd3053da25" />

<img width="842" height="390" alt="Screenshot 2026-11-25 175105" src="https://github.com/user-attachments/assets/719a4f3b-0395-4fb5-a8e2-f8521c2f986f" />

<img width="938" height="408" alt="Screenshot 2026-11-24 220232" src="https://github.com/user-attachments/assets/df99ec9b-f897-430e-8dd1-03b8ca7042c0" />

<img width="915" height="339" alt="Screenshot 2026-11-24 220417" src="https://github.com/user-attachments/assets/fb2f8849-7207-408b-82fa-2e74ad931c60" />

<img width="939" height="407" alt="Screenshot 2026-11-24 220319" src="https://github.com/user-attachments/assets/55b195ac-473f-4b53-86ab-8204700456af" />





