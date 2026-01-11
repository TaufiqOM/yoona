<?php

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAllActive() {
        $products = $this->db->fetchAll("SELECT * FROM products WHERE is_active = 1");
        foreach ($products as &$product) {
            $product['variants'] = $this->getVariants($product['id']);
        }
        return $products;
    }

    public function findById($id) {
        $product = $this->db->fetchOne("SELECT * FROM products WHERE id = :id", ['id' => $id]);
        if ($product) {
            $product['variants'] = $this->getVariants($id);
        }
        return $product;
    }

    public function getVariants($productId) {
        return $this->db->fetchAll("SELECT * FROM product_variants WHERE product_id = :pid AND is_active = 1", ['pid' => $productId]);
    }

    public function getAll($search = '') {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND name LIKE :search";
            $params['search'] = "%$search%";
        }
        
        $sql .= " ORDER BY created_at DESC";
        $products = $this->db->fetchAll($sql, $params);
        
        // Optimize? For now, N+1 query is acceptable for small POS
        foreach ($products as &$product) {
            $product['variants'] = $this->getVariants($product['id']);
            // Set display price from first variant if available
            if (!empty($product['variants'])) {
                $product['price'] = $product['variants'][0]['price'];
            }
        }
        return $products;
    }

    public function saveVariants($productId, $variants) {
        // Simple strategy: Delete all old variants and re-insert
        // In production, might want soft-delete or update existing IDs
        $this->db->delete('product_variants', 'product_id = :pid', ['pid' => $productId]);
        
        foreach ($variants as $variant) {
            if (!empty($variant['name']) && isset($variant['price']) && $variant['price'] !== '') {
                $this->db->insert('product_variants', [
                    'product_id' => $productId,
                    'name' => $variant['name'],
                    'price' => $variant['price'],
                    'is_active' => 1
                ]);
            }
        }
    }

    public function create($data) {
        return $this->db->insert('products', $data);
    }

    public function update($id, $data) {
        return $this->db->update('products', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('products', 'id = :id', ['id' => $id]);
    }
}
