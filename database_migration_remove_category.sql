-- Remove Category Column

USE food_pos;

-- Drop category column from products table
ALTER TABLE products DROP COLUMN category;
