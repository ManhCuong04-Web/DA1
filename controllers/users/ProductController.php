<?php

class ProductController
{
    public function index()
    {
        // Lấy cate_id từ URL
        $cate_id = $_GET['cate_id'] ?? null;

        $productModel = new Product();

        if ($cate_id) {
            // Lấy sản phẩm theo danh mục
            $products = $productModel->ListProductInCategory($cate_id);
            $title = $products[0]['cate_name'] ?? '';
        } else {
            // Nếu không có cate_id, hiển thị tất cả sản phẩm
            $products = $productModel->all();
            $title = 'Tất cả sản phẩm';
        }

        // Lấy danh mục để hiển thị menu bên trái
        $categories = (new Category)->all();

        return view(
            'clients.category.category',
            compact('products', 'categories', 'title')
        );
    }


    // Chi tiết sản phẩm
    public function show()
    {
        $id = $_GET['id'] ?? 0;

        $productModel = new Product();
        $product = $productModel->findById($id);

        // Kiểm tra tồn tại, trạng thái và số lượng sản phẩm
        if (
            !$product ||
            $product['status'] == 0 ||       // Ngừng kinh doanh
            $product['quantity'] <= 0        // Hết hàng
        ) {
            $_SESSION['error'] = "Sản phẩm đã hết hàng, ngừng kinh doanh hoặc không tồn tại.";
            header("Location: " . ROOT_URL . "?ctl=trangchu");
            exit;
        }

        // Lấy danh mục
        $categories = (new Category)->all();
        $title = $product['name'];

        // Lưu URI để redirect về sau khi thêm vào giỏ hàng
        $_SESSION['URI'] = $_SERVER['REQUEST_URI'];

        // Cập nhật số lượng giỏ hàng
        $_SESSION['totalQuantity'] = (new CartController)->totalQuantityInCart();

        // Lấy album ảnh từ bảng product_images
        $images = $productModel->getImages($id);

        // Lấy đánh giá
        $reviewModel = new ProductReview();
        $reviews = $reviewModel->getByProductId($id);
        $averageRating = $reviewModel->averageRating($id);

        // Truyền dữ liệu ra view
        return view(
            'clients.products.detail',
            compact('product', 'categories', 'title', 'images', 'reviews', 'averageRating')
        );
    }

    public function detail()
    {
        $id = $_GET['id'] ?? 0;

        $productModel = new Product();
        $product = $productModel->findById($id);

        // Kiểm tra tồn tại và số lượng
        if (
            !$product ||
            $product['status'] == 0 ||
            $product['quantity'] <= 0
        ) {
            $_SESSION['error'] = "Sản phẩm đã hết hàng, ngừng kinh doanh hoặc không tồn tại.";
            header("Location: " . ROOT_URL . "?ctl=trangchu");
            exit;
        }

        // Lấy album ảnh
        $images = $productModel->getImages($id);

        // Lấy đánh giá
        $reviewModel = new ProductReview();
        $reviews = $reviewModel->getByProductId($id);
        $averageRating = $reviewModel->averageRating($id);

        return view('clients.product_detail', compact('product', 'images', 'reviews', 'averageRating'));
    }
}
