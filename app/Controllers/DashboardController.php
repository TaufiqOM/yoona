<?php

class DashboardController extends Controller {
    private $saleModel;

    public function __construct() {
        $this->saleModel = new Sale();
    }

    public function index() {
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-t');
        $today = date('Y-m-d');

        // Summary for current month
        $monthSummary = $this->saleModel->getSummary($startDate, $endDate);
        
        // Summary for today
        $todaySummary = $this->saleModel->getSummary($today, $today);

        // Top Product this month
        $topProduct = $this->saleModel->getTopProducts(1, null, $startDate, $endDate);

        // Chart Data (Last 6 months)
        // This part needs a loop to generate months, for simplicity let's just do current month daily
        $chartData = $this->saleModel->getSalesByRange($startDate, $endDate);

        $this->view('dashboard.index', [
            'pageTitle' => 'Dashboard',
            'user' => Auth::user(),
            'monthSummary' => $monthSummary,
            'todaySummary' => $todaySummary,
            'topProduct' => $topProduct[0] ?? null,
            'chartData' => $chartData
        ]);
    }
}
