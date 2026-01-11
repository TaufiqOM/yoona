-- Migration to add customer_name column to sales table
-- Run this migration to add customer name feature

ALTER TABLE sales ADD COLUMN customer_name VARCHAR(255) DEFAULT 'Guest' AFTER total_amount;
