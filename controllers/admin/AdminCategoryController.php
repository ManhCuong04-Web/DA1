<?php

class AdminCategoryController
{
    public function index()
    {
        //Lấy session thông báo
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']); //xóa session
        $categories = (new Category)->all();
        return view('admin.categories.list', compact('categories', 'message'));
    }

    public function create()
    {
        return view('admin.categories.add');
    }

    public function store()
    {
        $data = $_POST;
        // dd($data);
        $cate_name = trim($data['cate_name'] ?? '');

        //  VALIDATION: kiểm tra rỗng
        if (empty($cate_name)) {
            // Gửi lỗi qua URL để hiển thị ở form
            $error = urlencode("Tên danh mục không được để trống!");
            header("Location: " . ADMIN_URL . "?ctl=adddm&error=$error");
            exit;
        }

        // Nếu hợp lệ thì lưu
        (new Category)->create($data);
        $_SESSION['message'] = "Thêm dữ liệu thành công";
        header('location: ' . ADMIN_URL . '?ctl=listdm');
        die;

    }

    public function edit()
    {
        $id = $_GET['id'];
        $category = (new Category)->find($id);
        //Lấy session thông báo
        $message = $_SESSION['message'] ?? '';
        unset($_SESSION['message']); //xóa session
        return view('admin.categories.edit', compact('category', 'message'));
    }
    public function update()
    {
        $data = $_POST;
        (new Category)->update($data['id'], $data);

        $_SESSION['message'] = "Cập nhật dữ liệu thành công";
        header('location: ' . ADMIN_URL . '?ctl=editdm&id=' . $data['id']);
        die;
    }
    public function delete()
    {

        $id = $_GET['id'];
        // kiểm tra xem có dữ liệu thuộc category hay không
        $products = (new Product)->ListProductInCategory($id);
        if($products){
            $_SESSION['message'] = "Không thể xóa vì có sản phẩm trong danh mục";
            header("location: " . ADMIN_URL . "?ctl=listdm");
            return;
        }
        (new Category)->delete($id);
        $_SESSION['message'] = "Xóa dữ liệu thành công";
        header("location: " . ADMIN_URL . "?ctl=listdm");
        return;
    }
}
