<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/BaseModel.php';

class AuthController
{
    public function signup()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

            $user = new User();

            // ✅ Kiểm tra email đã tồn tại
            if ($user->findByEmail($email)) {
                $error = "Email đã tồn tại. Vui lòng sử dụng email khác.";
                return view('clients.user.signup', compact('error'));
            }

            // ✅ Tạo user mới
            $user->create([
                'full_name' => $full_name,
                'email' => $email,
                'password' => $password, // đã được hash trong model
                'phone' => $phone,
                'address' => $address,
            ]);

            // ✅ Chuyển hướng sau khi đăng ký thành công
            header('Location: ' . ROOT_URL . '?ctl=login');
            exit;
        }

        // Nếu là GET request thì hiển thị form
        return view('clients.user.signup');
    }



    public function login()
    {
        $error = null;
        $message = session_flash('message');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user) {
                // ❌ Nếu user bị khóa
                if ($user['active'] == 0) {
                    $error = "Tài khoản của bạn đã bị khóa!";
                }
                // ✅ Kiểm tra mật khẩu đúng
                elseif (password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $user;
                    $_SESSION['is_admin'] = ($user['role'] === 'admin') ? 1 : 0; // ✅ gán biến kiểm tra quyền

                    if ($user['role'] == 'admin') {
                        header("Location: " . ADMIN_URL);
                        exit;
                    } else {
                        header("Location: " . ROOT_URL);
                        exit;
                    }
                }
            } else {
                $error = "Sai email hoặc mật khẩu!";
            }
        }

        return view('clients.user.login', compact('message', 'error'));
    }

    // kiểm tra tồn tại
    private function isUserExists($email, $phone)
    {
        $userModel = new User();
        $existingUser = $userModel->findOne([
            'email' => $email,
            'phone' => $phone
        ]);

        return $existingUser ? true : false;
    }

    public function logout()
    {
        unset($_SESSION['user']);
        header('Location:' . ROOT_URL . '?ctl=login');
        die;
    }
    public function profile()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }

        $user = $_SESSION['user'];

        return view('clients.user.profile', compact('user'));
    }

    public function editProfile()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }

        $userModel = new User();
        $user = $_SESSION['user'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $updatedData = [
                'full_name' => $_POST['full_name'],
                'address' => $_POST['address'],
                'phone' => $_POST['phone']
            ];

            // Cập nhật vào DB
            $userModel->update($user['id'], $updatedData);

            // Cập nhật session để hiển thị đúng
            $_SESSION['user'] = array_merge($user, $updatedData);

            // Quay lại trang hồ sơ
            header("Location: " . ROOT_URL . "?ctl=profile");
            exit;
        }

        return view('clients.user.edit-profile', compact('user'));
    }

    public function changePassword()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }

        $user = $_SESSION['user'];
        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $oldPassword = $_POST['old_password'];
            $newPassword = $_POST['new_password'];

            // Lấy người dùng từ DB
            $dbUser = $userModel->findByEmail($user['email']);

            if (!$dbUser || !password_verify($oldPassword, $dbUser['password'])) {
                echo "<script>alert('Mật khẩu cũ không đúng!');window.history.back();</script>";
                exit;
            }

            // Hash và cập nhật mật khẩu mới
            $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $userModel->update($user['id'], ['password' => $hashedNewPassword]);

            echo "<script>alert('Đổi mật khẩu thành công!');window.location.href='" . ROOT_URL . "?ctl=profile';</script>";
            exit;
        }

        return view('clients.user.change-password'); // hiển thị form nếu GET
    }
}
