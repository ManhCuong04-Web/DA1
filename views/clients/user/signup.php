<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="./assets/css/SingUp.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
</head>

<body>
    <div class="container">
        <div class="left-panel">
            <div class="welcome-text">
                <h1>Hãy tham gia cùng chúng tôi!</h1>
                <p>Chào mừng bạn đã đến với cửa hàng của chúng tôi.</p>
                <p class="login-prompt">Đã có tài khoản? <a href="<?= ROOT_URL . '?ctl=login' ?>">Đăng nhập</a></p>
            </div>
        </div>
        <div class="right-panel">
            <div class="signup-form">
                <h2>Đăng ký</h2>

              

                <form id="signupForm" method="POST" action="<?= ROOT_URL . '?ctl=signup' ?>">

                    <div class="input-group">
                        <input type="text" name="full_name" placeholder="Mời nhập họ tên" required
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Mời nhập email" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Mời nhập mật khẩu" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="phone" placeholder="Mời nhập số điện thoại" required
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="input-group">
                        <input type="text" name="address" placeholder="Mời nhập địa chỉ" required
                               value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                    </div>

                    <button type="submit" class="signup-button">Đăng ký ngay</button>
                </form>

                <div class="or-divider">
                    <span>Hoặc</span>
                </div>

                <button class="social-signup google-signup" id="googleSignUp">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_%22G%22_logo.svg/768px-Google_%22G%22_logo.svg.png"
                         alt="Google Logo" class="google-logo">
                    Đăng nhập bằng tài khoản Google
                </button>
            </div>
        </div>
    </div>
      <!-- Hiển thị lỗi -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" style="color:red; margin-bottom: 10px;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
</body>

</html>
