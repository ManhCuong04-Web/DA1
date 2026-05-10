<?php
class DashboardController
{
public function index() {
    $productCount = (new Product())->countAll();
    $userCount = (new User())->countAll();
    $orderCount = (new Order())->countAll();
    $orderModel = new Order();

    $totalRevenue = $orderModel->getTotalRevenue();
    $revenueToday = $orderModel->getRevenueByDay(date('Y-m-d'));
    $revenueWeek = $orderModel->getRevenueByWeek(date('Y-m-d'));
    $revenueMonth = $orderModel->getRevenueByMonth(date('Y-m'));

    $chartDataDay = array_reverse($orderModel->getRevenueLast7Days());
    $chartDataWeek = array_reverse($orderModel->getRevenueLast4Weeks());
    $chartDataMonth = array_reverse($orderModel->getRevenueLast6Months());

    return view('admin.dashboard', compact(
        'productCount', 'userCount', 'orderCount', 'totalRevenue',
        'revenueToday', 'revenueWeek', 'revenueMonth',
        'chartDataDay', 'chartDataWeek', 'chartDataMonth'
    ));
}


}
