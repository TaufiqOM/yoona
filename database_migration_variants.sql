-- Migration for Product Variants

USE food_pos;

-- 1. Create product_variants table
CREATE TABLE IF NOT EXISTS product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    name VARCHAR(100),
    price DECIMAL(10, 2),
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 2. Migrate existing products to have at least one 'Standard' variant
-- This ensures the new logic works with old data
INSERT INTO product_variants (product_id, name, price) 
SELECT id, 'Standard', price 
FROM products 
WHERE id NOT IN (SELECT product_id FROM product_variants);

-- 3. Update sale_items table to track variants
-- We use a stored procedure or simple conditional logic if supporting advanced migration tools,
-- but for raw SQL execution, we'll assume the column needs to be added.
-- Note: If running multiple times, this might error if column exists.
-- For safety, you can check manually or separate this command.

ALTER TABLE sale_items ADD COLUMN variant_id INT NULL AFTER product_id;
ALTER TABLE sale_items ADD CONSTRAINT fk_variant FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE SET NULL;
