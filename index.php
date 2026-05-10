<?php
session_start();

// controlleer
require_once __DIR__ . "/controllers/users/ProductController.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/HomeController.php";
require_once __DIR__ . "/controllers/CartController.php";
require_once __DIR__ . "/controllers/ReviewController.php";
require_once __DIR__ . "/controllers/WarningController.php";
require_once __DIR__ . "/controllers/SearchController.php";


// $controller = new HomeController();
// $controller->index();

require_once __DIR__ . "/env.php";
require_once __DIR__ . "/common/function.php";


// model
require_once __DIR__ . "/models/BaseModel.php";
require_once __DIR__ . "/models/Category.php";
require_once __DIR__ . "/models/Product.php";
require_once __DIR__ . "/models/user.php";
require_once __DIR__ . "/models/Order.php";
require_once __DIR__ . "/models/OrderStatusHistory.php";
require_once __DIR__ . "/models/ProductReview.php";
// require_once __DIR__ . "/models/Warning.php";    


// lấy biến ctl làm điều khiển
$ctl = $_GET['ctl'] ?? 'home';



match ($ctl) {
    '', 'home' => (new HomeController)->index(),
    'category'  => (new ProductController)->index(),
    'product'  => (new ProductController)->index(),
    'detail' => (new ProductController)->show(),
    'signup' => (new AuthController)->signup(),
    'login' => (new AuthController)->login(),
    'logout' => (new AuthController)->logout(), // ✅ Thêm nếu cần
    'add-cart' => (new CartController)->addToCart(),
    'view-cart' => (new CartController)->viewCart(),
    'delete-cart'   => (new CartController)->deleteProductInCart(),
    'update_cart'   => (new CartController)->updateCart(),

     'payment_info' => (new CartController)->paymentInfo(),

    // profile
    'profile'               => (new AuthController)->profile(),
    'edit-profile'               => (new AuthController)->editProfile(),
    'change-password'               => (new AuthController)->changePassword(),

    // Thanh toans
    'view-checkout'   => (new CartController)->viewCheckout(),
    'checkout'   => (new CartController)->checkOut(),
    'success'   => (new CartController)->success(),

    // theo dõi lịch sử đơn hàng
    'order-history'   => (new CartController)->orderHistory(),
    'order-tracking'   => (new CartController)->orderTracking(),
    'orders-delivered'   => (new CartController)->deliveredOrders(),
    'orders-canceled'   => (new CartController)->canceledOrders(),
    'order-reset'   => (new CartController)->orderReset(),
    'cancel-order'   => (new CartController)->ordersCanceled(),
    //  Bình luận
    'review-store'   => (new ReviewController)->store(),


// cảnh báo
'user-warnings' => (new WarningController())->inbox(),
// Tìm kiếm
'search' => (new SearchController())->index(),



 
};
