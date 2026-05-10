<?php
class SearchController {
    public function index() {
        $keyword = trim($_GET['keyword'] ?? '');
        $products = [];

        if ($keyword !== '') {
            $products = (new Product())->searchByKeyword($keyword);
        }

        // hiển thị ra view search_result.php
        return view('clients.search', compact('products', 'keyword'));
    }
}
