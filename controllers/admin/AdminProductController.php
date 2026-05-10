<?php

class AdminProductController
{
    public function index()
    {
        $products = (new Product)->all();
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']);
        return view('admin.products.list', compact('products', 'message'));
    }

    public function create()
    {
        $categories = (new Category)->all();
        return view('admin.products.add', compact('categories'));
    }

    public function store()
    {
        $data = $_POST;
        $productModel = new Product;

        // ✅ Validate dữ liệu bắt buộc
        if (
            empty($data['name']) ||
            $data['price'] === '' ||
            $data['quantity'] === '' ||
            empty($data['content']) ||
            !isset($data['status'])
        ) {
            $_SESSION['error'] = "Vui lòng nhập đầy đủ các trường bắt buộc.";
            $_SESSION['old'] = $data; // lưu lại dữ liệu cũ để hiển thị lại form
            header("location: " . ADMIN_URL . "?ctl=addsp");
            exit;
        }

        // ✅ Validate số
        if (!is_numeric($data['price']) || $data['price'] < 0) {
            $_SESSION['error'] = "Giá sản phẩm phải là số không âm.";
            $_SESSION['old'] = $data;
            header("location: " . ADMIN_URL . "?ctl=addsp");
            exit;
        }

        if (!is_numeric($data['quantity']) || $data['quantity'] < 0) {
            $_SESSION['error'] = "Số lượng phải là số không âm.";
            $_SESSION['old'] = $data;
            header("location: " . ADMIN_URL . "?ctl=addsp");
            exit;
        }

        // Xử lý ảnh đại diện
        $image = "";
        if ($_FILES['image']['size'] > 0) {
            $image = "images/" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], ROOT_DIR . $image);
        }
        $data['image'] = $image;

        // Thêm sản phẩm
        $productModel->create($data);
        $productId = $productModel->conn->lastInsertId();

        // Xử lý album ảnh
        if (!empty($_FILES['album']['name'][0])) {
            foreach ($_FILES['album']['name'] as $key => $name) {
                if ($_FILES['album']['size'][$key] > 0) {
                    $path = "images/" . $name;
                    move_uploaded_file($_FILES['album']['tmp_name'][$key], ROOT_DIR . $path);
                    $productModel->addImage($productId, $path);
                }
            }
        }

        $_SESSION['message'] = "Thêm sản phẩm thành công";
        header("Location: " . ADMIN_URL . "?ctl=listsp");
        exit;
    }


    public function edit()
    {
        $id = $_GET['id'];
        $productModel = new Product;
        $product = $productModel->findById($id);
        $categories = (new Category)->all();
        $images = $productModel->getImages($id);

        return view('admin.products.edit', compact('product', 'categories', 'images'));
    }

    public function update()
    {
        $data = $_POST;
        $productModel = new Product;

        // Kiểm tra dữ liệu bắt buộc
        if (
            empty($data['name']) ||
            $data['price'] === '' ||
            $data['quantity'] === '' ||
            empty($data['content']) ||
            !isset($data['status'])
        ) {
            $_SESSION['error'] = "Vui lòng nhập đầy đủ các trường bắt buộc.";
            $_SESSION['old'] = $data;
            header("location: " . ADMIN_URL . "?ctl=editsp&id=" . $data['id']);
            exit;
        }

        // Xử lý ảnh đại diện
        if ($_FILES['image']['size'] > 0) {
            $image = "images/" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], ROOT_DIR . $image);
        } else {
            $image = $data['old_image'];
        }
        $data['image'] = $image;

        // Cập nhật sản phẩm
        $productModel->update($data['id'], $data);

        // Xử lý album ảnh mới thêm
        if (!empty($_FILES['album']['name'][0])) {
            foreach ($_FILES['album']['name'] as $key => $name) {
                if ($_FILES['album']['size'][$key] > 0) {
                    $path = "images/" . $name;
                    move_uploaded_file($_FILES['album']['tmp_name'][$key], ROOT_DIR . $path);
                    $productModel->addImage($data['id'], $path);
                }
            }
        }

        $_SESSION['message'] = "Cập nhật sản phẩm thành công.";
        header("location: " . ADMIN_URL . "?ctl=listsp");
        exit;
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = "Không tìm thấy sản phẩm.";
            header("Location: " . ADMIN_URL . "?ctl=listsp");
            exit;
        }

        $productModel = new Product;
        $product = $productModel->findById($id);
        $album = $productModel->getImages($id);

        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại.";
            header("Location: " . ADMIN_URL . "?ctl=listsp");
            exit;
        }

        return view('admin.products.show', compact('product', 'album'));
    }

    public function delete()
    {
        $id = $_GET['id'];
        $productModel = new Product;

        // Xóa mềm sản phẩm (ẩn với user, giữ dữ liệu đơn hàng cũ)
        $productModel->softDelete($id);

        $_SESSION['message'] = "Đã ẩn sản phẩm, không hiển thị với người dùng.";
        header("Location: " . ADMIN_URL . "?ctl=listsp");
        exit;
    }
}
