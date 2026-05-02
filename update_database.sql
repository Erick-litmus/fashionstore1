-- Update Orders Table to Track M-Pesa Payments
-- Run this to add payment tracking columns

ALTER TABLE `orders` ADD COLUMN `CheckoutRequestID` VARCHAR(255) UNIQUE AFTER `OrderID`;
ALTER TABLE `orders` ADD COLUMN `MpesaReceiptNumber` VARCHAR(100) AFTER `CheckoutRequestID`;
ALTER TABLE `orders` ADD COLUMN `PhoneNumber` VARCHAR(20) AFTER `MpesaReceiptNumber`;
ALTER TABLE `orders` ADD COLUMN `PaymentStatus` ENUM('pending', 'confirmed', 'failed') DEFAULT 'pending' AFTER `Status`;
ALTER TABLE `orders` ADD COLUMN `PaymentTimestamp` TIMESTAMP NULL AFTER `PaymentStatus`;

-- Add index for faster payment lookups
ALTER TABLE `orders` ADD INDEX `idx_checkout_request` (`CheckoutRequestID`);
ALTER TABLE `orders` ADD INDEX `idx_payment_status` (`PaymentStatus`);
