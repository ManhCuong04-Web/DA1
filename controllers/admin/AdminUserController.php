<?php
require_once __DIR__ . '/../../models/User.php';

class AdminUserController {

    public function index() {
        $userModel = new User();
        $users = $userModel->all();
        include_once __DIR__ . '/../../views/admin/users/list.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        $userModel = new User();
        $user = $userModel->find($id);
        include_once __DIR__ . '/../../views/admin/users/edit.php';
    }

    public function update() {
        $userModel = new User();
        $userModel->update($_POST);
        header("Location: index.php?ctl=listuser");
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        $userModel = new User();
        $userModel->delete($id);
        header("Location: index.php?ctl=listuser");
    }

    // ✅ KHÓA người dùng (trừ admin)
    public function lockUser() {
        $id = $_GET['id'] ?? null;
        $userModel = new User();
        $user = $userModel->find($id);

        if ($user && $user['role'] !== 'admin') {
            $userModel->updateActive($id, 0);
        }

        header("Location: index.php?ctl=listuser");
    }

    // ✅ KÍCH HOẠT người dùng
    public function unlockUser() {
        $id = $_GET['id'] ?? null;
        $userModel = new User();
        $user = $userModel->find($id);
        
        if ($user) {
            $userModel->updateActive($id, 1);
        }

        header("Location: index.php?ctl=listuser");
    }
}
