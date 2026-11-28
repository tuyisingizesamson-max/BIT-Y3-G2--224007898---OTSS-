USE onlinetailoringservicesystem;

ALTER TABLE customers ADD COLUMN IF NOT EXISTS measurements TEXT NULL AFTER phone;
UPDATE customers
SET measurements = legacy_measurements
WHERE measurements IS NULL AND legacy_measurements IS NOT NULL;
ALTER TABLE customers
    DROP COLUMN IF EXISTS legacy_measurements,
    DROP COLUMN IF EXISTS chest,
    DROP COLUMN IF EXISTS waist,
    DROP COLUMN IF EXISTS hip,
    DROP COLUMN IF EXISTS shoulder,
    DROP COLUMN IF EXISTS sleeve_length,
    DROP COLUMN IF EXISTS arm_length,
    DROP COLUMN IF EXISTS neck,
    DROP COLUMN IF EXISTS trouser_length;
