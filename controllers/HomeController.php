<?php
// include_once 'models/BaseModel.php';
// include_once 'models/Category.php';
// include_once 'models/Product.php';

class HomeController
{
    public function index()
    {
        $categoryModel = new Category();
        $productModel = new Product();

        // Lấy tất cả danh mục
        $categories = $categoryModel->getAll();

        // Lấy sản phẩm theo từng danh mục
        $productsByCategory = [];
        foreach ($categories as $cate) {
            $productsByCategory[$cate['id']] = [
                'category' => $cate,
                'products' => $productModel->ListProductInCategory($cate['id'])
            ];
        }

        // Trả dữ liệu sang view
        return view("clients.home", compact('productsByCategory', 'categories'));
    }
    
}

