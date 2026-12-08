# Putting the Papa's Pizzeria demo online (Railway + Stripe test mode)

## 1. Stripe test keys (free, no real money)
1. Create a Stripe account, switch to **Test mode**, open Developers > API keys.
2. Copy the **Secret key** (starts with `sk_test_`). Keep it private. Never put it in the code or on GitHub.
3. Test card for every payment: `4242 4242 4242 4242`, any future date, any 3 digits.

## 2. Railway
1. New Project > Deploy from GitHub repo > pick `Papas-Pizzeria`. Railway builds the `Dockerfile`.
2. In the same project, add a **MySQL** database.
3. Import `init.sql` into that database (Railway's MySQL "Data" tab or any MySQL client). Optional: then import `demo_data.sql` for a starter menu.
4. On the web service, open **Variables** and add (use Railway's reference to the MySQL service for the DB values):
   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`,
   `STRIPE_SECRET_KEY` (your `sk_test_...`), `DEMO_MODE=1`.
5. Generate a public domain for the web service, then test: register, add a pizza, pay with the test card, and check the order shows as **completed** in the admin panel.

## 3. Admin login
`papas_admin` with the new password given to you separately. Change it from the admin "Update Profile" page.

## Already have a database from the old init.sql?
Run `migrations/001_stripe_and_passwords.sql` once.

## Notes
- Do not publish phpMyAdmin (it is only for local use in `docker-compose.yml`).
- Card payments are confirmed when the customer returns to the site. A production shop would also add a Stripe webhook.
- The Dockerfile has not been run on Railway yet: check the first build log.
