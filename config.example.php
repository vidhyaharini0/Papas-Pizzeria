<?php
// For hosts without environment variables (e.g. InfinityFree).
// 1. Copy this file to "config.php" (same folder) and fill in your values.
// 2. NEVER upload config.php to GitHub (it is already in .gitignore).

putenv('DB_HOST=sqlXXX.example.com');
putenv('DB_NAME=your_database_name');
putenv('DB_USER=your_database_user');
putenv('DB_PASSWORD=your_database_password');

// Stripe TEST secret key (starts with sk_test_). Leave out to hide the card option.
putenv('STRIPE_SECRET_KEY=sk_test_...');

// Show the "test payments only" banner on the public demo.
putenv('DEMO_MODE=1');

// Your site's address, without a trailing slash (needed so Stripe can send customers back).
putenv('APP_URL=https://your-site.example.com');
