<?php

class PosController extends Controller {
    private $productModel;
    private $saleModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->saleModel = new Sale();
    }

    public function index() {
        $products = $this->productModel->getAllActive();
        $this->view('pos.index', [
            'pageTitle' => 'Point of Sale',
            'products' => $products,
            'noLayout' => false
        ]);
    }

    public function store() {
        // Handle AJAX Checkout
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['items'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Cart is empty']);
            exit;
        }

        try {
            $user = Auth::user();
            
            $saleData = [
                'branch_id' => $user['branch_id'] ?? 1, // Default to 1 if null (Admin)
                'user_id' => $user['id'],
                'total_amount' => $input['total'],
                'customer_name' => $input['customer_name'] ?? 'Guest'
            ];

            $saleId = $this->saleModel->create($saleData);
            $this->saleModel->addItems($saleId, $input['items']);

            echo json_encode(['success' => true, 'message' => 'Transaction success', 'sale_id' => $saleId]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
