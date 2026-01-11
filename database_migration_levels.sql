-- Add Level Feature

USE food_pos;

-- Add max_level to products (Null means no level feature)
ALTER TABLE products ADD COLUMN max_level INT DEFAULT NULL;

-- Add level to sale_items (Default 0)
ALTER TABLE sale_items ADD COLUMN level INT DEFAULT 0;
