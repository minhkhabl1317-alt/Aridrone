-- Safe migration for MySQL 8+
-- Adds both canonical app columns and compatibility aliases to prevent unknown-column errors.
ALTER TABLE service_requests
ADD COLUMN IF NOT EXISTS completion_total DECIMAL(14, 2) NULL AFTER estimated_cost,
ADD COLUMN IF NOT EXISTS completion_fee DECIMAL(14, 2) NOT NULL DEFAULT 0 AFTER completion_total,
ADD COLUMN IF NOT EXISTS completion_note TEXT NULL AFTER completion_fee,
ADD COLUMN IF NOT EXISTS customer_approval ENUM ('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING' AFTER status,
ADD COLUMN IF NOT EXISTS customer_approval_status ENUM ('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING' AFTER customer_approval,
ADD COLUMN IF NOT EXISTS rejection_reason VARCHAR(255) NULL AFTER customer_approval_status,
ADD COLUMN IF NOT EXISTS payment_method ENUM ('CASH', 'BANK_TRANSFER') NOT NULL DEFAULT 'CASH' AFTER completion_note,
ADD COLUMN IF NOT EXISTS payment_status ENUM ('UNPAID', 'PENDING', 'PAID') NOT NULL DEFAULT 'UNPAID' AFTER payment_method;

-- Optional compatibility for columns used by the newer technician flow.
ALTER TABLE service_requests
ADD COLUMN IF NOT EXISTS additional_cost DECIMAL(14, 2) NOT NULL DEFAULT 0 AFTER completion_total,
ADD COLUMN IF NOT EXISTS final_payment_method ENUM ('CASH', 'BANK_TRANSFER') NULL AFTER rejection_reason,
ADD COLUMN IF NOT EXISTS final_payment_amount DECIMAL(14, 2) NULL AFTER final_payment_method,
ADD COLUMN IF NOT EXISTS payment_received_at TIMESTAMP NULL AFTER final_payment_amount;

-- Keep the newer workflow status list aligned with the app logic.
ALTER TABLE service_requests MODIFY COLUMN status ENUM (
  'PENDING',
  'ACCEPTED',
  'EN_ROUTE',
  'ARRIVED',
  'INSPECTING',
  'COMPLETED',
  'AWAITING_CUSTOMER_APPROVAL',
  'PAYMENT_PENDING',
  'PAYMENT_RECEIVED',
  'CANCELLED'
) NOT NULL DEFAULT 'PENDING';
