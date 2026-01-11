<?php

class ReportController extends Controller {
    private $saleModel;
    private $branchModel;
    private $userModel;

    public function __construct() {
        $this->saleModel = new Sale();
        $this->branchModel = new Branch();
        $this->userModel = new User();
    }

    public function index() {
        // Filters
        $startDate = Request::get('start_date', date('Y-m-01'));
        $endDate = Request::get('end_date', date('Y-m-t'));
        $branchId = Request::get('branch_id'); // If empty, means ALL branches
        $userId = Request::get('user_id'); // If empty, means ALL users

        // 1. Financial Report (Daily Sales for Chart)
        $dailySales = $this->saleModel->getSalesByRange($startDate, $endDate, $branchId, $userId);
        
        // 2. Favorite Products
        $topProducts = $this->saleModel->getTopProducts(10, $branchId, $startDate, $endDate, $userId);

        // 3. Detailed Sales
        $salesList = $this->saleModel->getSalesList(100, 0, $branchId, $startDate, $endDate, $userId);

        // 4. Summary Stats
        $summary = $this->saleModel->getSummary($startDate, $endDate, $branchId, $userId);

        // 5. Branch Comparison (Best Selling Product per Branch) - If All Branches selected
        $branchBestProducts = [];
        if (!$branchId) {
            $branches = $this->branchModel->getAll();
            foreach ($branches as $branch) {
                $top = $this->saleModel->getTopProducts(1, $branch['id'], $startDate, $endDate, $userId);
                if (!empty($top)) {
                    $branchBestProducts[] = [
                        'branch_name' => $branch['name'],
                        'product_name' => $top[0]['name'],
                        'qty' => $top[0]['total_qty']
                    ];
                }
            }
        }

        $allBranches = $this->branchModel->getAll();
        $allUsers = $this->userModel->getAll();

        $this->view('reports.index', [
            'pageTitle' => 'Laporan Penjualan',
            'dailySales' => $dailySales,
            'topProducts' => $topProducts,
            'salesList' => $salesList,
            'summary' => $summary,
            'branchBestProducts' => $branchBestProducts,
            'branches' => $allBranches,
            'users' => $allUsers,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'branch_id' => $branchId,
                'user_id' => $userId
            ]
        ]);
    }
}
