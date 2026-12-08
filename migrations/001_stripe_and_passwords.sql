-- Run this ONCE on a database that was created from the old init.sql.
-- (A fresh database made from the new init.sql already has these changes.)

-- Modern password hashes are 60 characters; the old columns held only 50.
ALTER TABLE `users` MODIFY `password` varchar(255) NOT NULL;
ALTER TABLE `admin` MODIFY `password` varchar(255) NOT NULL;

-- Remembers which Stripe payment belongs to which order.
ALTER TABLE `orders` ADD COLUMN `stripe_session_id` varchar(255) DEFAULT NULL;
