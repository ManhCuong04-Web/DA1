<?php

session_start();
require_once __DIR__ . "/../env.php";
require_once __DIR__ . "/../common/function.php";


// model
require_once __DIR__ . "/../models/BaseModel.php";
require_once __DIR__ . "/../models/Category.php";
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Order.php";
require_once __DIR__ . "/../models/ProductReview.php";


// controlleer
require_once __DIR__ . "/../controllers/admin/AdminProductController.php";
require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/AdminCategoryController.php";
require_once __DIR__ . "/../controllers/admin/AdminUserController.php";
require_once __DIR__ . "/../controllers/admin/AdminOrderController.php";
require_once __DIR__ . "/../controllers/admin/AdminReviewController.php";


// lấy biến ctl làm điều khiển
$ctl = $_GET['ctl'] ?? '';
// var_dump($ctl);
// echo "<pre>CTL nhận vào: [$ctl]</pre>";
match ($ctl) {
  '' => (new DashboardController)->index(),
  'listdm' => (new AdminCategoryController)->index(),
  'adddm' => (new AdminCategoryController)->create(),
  'storedm' => (new AdminCategoryController)->store(),
  'editdm' => (new AdminCategoryController)->edit(),
  'updatedm' => (new AdminCategoryController)->update(),
  'deletedm' => (new AdminCategoryController)->delete(),
  // 
  'listsp' => (new AdminProductController)->index(),
  'addsp' => (new AdminProductController)->create(),
  'storesp' => (new AdminProductController)->store(),
  'editsp' => (new AdminProductController)->edit(),
  'updatesp' => (new AdminProductController)->update(),
  'deletesp' => (new AdminProductController)->delete(),
  'showsp' => (new AdminProductController)->show(),

  // 
  'listuser' => (new AdminUserController)->index(),
  'lockuser' => (new AdminUserController)->lockUser(),
  'unlockuser' => (new AdminUserController)->unlockUser(),

  'deleteuser' => (new AdminUserController)->delete(),


  // 
    'admin-orders' => (new AdminOrderController)->index(),
    'admin-orders-show' => (new AdminOrderController)->show(),
    'admin-orders-update-status' => (new AdminOrderController)->updateStatus(),
    // 
    // Quản lý review
'admin-review' => (new AdminReviewController)->index(),
'admin-review-approve' => (new AdminReviewController)->approve(),
'admin-review-warn' => (new AdminReviewController)->warn(),

   default => die("Không tìm thấy route phù hợp với ctl: [$ctl]"),
};
