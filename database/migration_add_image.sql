-- Run ONLY if you already imported the old schema and want to keep your data.
USE farm_market;
ALTER TABLE produce ADD COLUMN image_path VARCHAR(255) NULL AFTER available;
