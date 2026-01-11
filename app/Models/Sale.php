<?php

class Sale {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $saleId = $this->db->insert('sales', [
            'branch_id' => $data['branch_id'],
            'user_id' => $data['user_id'],
            'total_amount' => $data['total_amount'],
            'customer_name' => $data['customer_name'] ?? 'Guest',
            'sale_date' => date('Y-m-d H:i:s')
        ]);

        return $saleId;
    }

    public function addItems($saleId, $items) {
        foreach ($items as $item) {
            $this->db->insert('sale_items', [
                'sale_id' => $saleId,
                'product_id' => $item['id'],
                'variant_id' => $item['variant_id'],
                'level' => $item['level'] ?? 0, // Add Level (default 0)
                'quantity' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['qty']
            ]);
        }
    }

    public function getMonthlySales($month, $year, $branchId = null) {
        $sql = "SELECT DATE(sale_date) as date, SUM(total_amount) as total 
                FROM sales 
                WHERE MONTH(sale_date) = :month AND YEAR(sale_date) = :year";
        
        $params = ['month' => $month, 'year' => $year];

        if ($branchId) {
            $sql .= " AND branch_id = :branch_id";
            $params['branch_id'] = $branchId;
        }

        $sql .= " GROUP BY DATE(sale_date)";

        return $this->db->fetchAll($sql, $params);
    }
    
    public function getSalesByRange($startDate, $endDate, $branchId = null, $userId = null) {
        $sql = "SELECT DATE(sale_date) as date, SUM(total_amount) as total 
                FROM sales 
                WHERE DATE(sale_date) BETWEEN :start AND :end";
        
        $params = ['start' => $startDate, 'end' => $endDate];

        if ($branchId) {
            $sql .= " AND branch_id = :branch_id";
            $params['branch_id'] = $branchId;
        }
        
        if ($userId) {
            $sql .= " AND user_id = :user_id";
            $params['user_id'] = $userId;
        }

        $sql .= " GROUP BY DATE(sale_date)";

        return $this->db->fetchAll($sql, $params);
    }

    public function getTopProducts($limit = 5, $branchId = null, $startDate = null, $endDate = null, $userId = null) {
        $sql = "SELECT p.name, SUM(si.quantity) as total_qty 
                FROM sale_items si
                JOIN sales s ON si.sale_id = s.id
                JOIN products p ON si.product_id = p.id
                WHERE 1=1";
        
        $params = [];

        if ($branchId) {
            $sql .= " AND s.branch_id = :branch_id";
            $params['branch_id'] = $branchId;
        }

        if ($startDate && $endDate) {
            $sql .= " AND DATE(s.sale_date) BETWEEN :start_date AND :end_date";
            $params['start_date'] = $startDate;
            $params['end_date'] = $endDate;
        }
        
        if ($userId) {
            $sql .= " AND s.user_id = :user_id";
            $params['user_id'] = $userId;
        }

        $sql .= " GROUP BY p.id ORDER BY total_qty DESC LIMIT " . (int)$limit;

        return $this->db->fetchAll($sql, $params);
    }

    public function getSummary($startDate, $endDate, $branchId = null, $userId = null) {
        $sql = "SELECT COUNT(*) as total_transactions, SUM(total_amount) as total_revenue 
                FROM sales 
                WHERE DATE(sale_date) BETWEEN :start AND :end";
        
        $params = ['start' => $startDate, 'end' => $endDate];

        if ($branchId) {
            $sql .= " AND branch_id = :branch_id";
            $params['branch_id'] = $branchId;
        }
        
        if ($userId) {
            $sql .= " AND user_id = :user_id";
            $params['user_id'] = $userId;
        }

        return $this->db->fetchOne($sql, $params);
    }

    public function getSalesList($limit = 100, $offset = 0, $branchId = null, $startDate = null, $endDate = null, $userId = null) {
        $sql = "SELECT s.*, b.name as branch_name, u.name as cashier_name 
                FROM sales s
                LEFT JOIN branches b ON s.branch_id = b.id
                LEFT JOIN users u ON s.user_id = u.id
                WHERE 1=1";
        
        $params = [];

        if ($branchId) {
            $sql .= " AND s.branch_id = :branch_id";
            $params['branch_id'] = $branchId;
        }

        if ($startDate && $endDate) {
            $sql .= " AND DATE(s.sale_date) BETWEEN :start_date AND :end_date";
            $params['start_date'] = $startDate;
            $params['end_date'] = $endDate;
        }
        
        if ($userId) {
            $sql .= " AND s.user_id = :user_id";
            $params['user_id'] = $userId;
        }

        $sql .= " ORDER BY s.sale_date DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        return $this->db->fetchAll($sql, $params);
    }
}
