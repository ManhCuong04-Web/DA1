
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Account</title>
    <link rel="stylesheet" href="./assets/css/Login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
</head>

<body>
    <?php if(session_flash('message') != '') : ?>
        <div class="alert alert-succes">
        <?=  $message ?>
        </div>
        <?php endif ?>

            <?php if($error) : ?>
        <div class="alert alert-succes">
        <?=  $error ?>
        </div>
        <?php endif ?>

        <!-- THông báo dăng nhập nthatas bại -->



    <div class="container">
        <div class="left-panel">
            <div class="company-name">
                <a href="<?= ROOT_URL ?>">3DS Max</a>
            </div>
            <div class="welcome-text">
                Rất vui vì được gặp lại bạn
                <h1>Chào mừng quý khách đã trở lại</h1>
                <p>Cuộc phiêu lưu đã tạm dừng — giờ đã trở lại.
                    Những địa điểm mới, những gương mặt mới, những câu chuyện mới đang chờ đón.
                    Bạn đã sẵn sàng viết nên chương tiếp theo của mình chưa?
                </p>
            </div>
            <div class="waves"></div>
        </div>
        <div class="right-panel">
            <h2>Login Account</h2>
            <form id="loginForm" method="POST" action="<?= ROOT_URL . '?ctl=login' ?>">
                <div class="input-group">
                    <input type="text" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="options">
                    <label>
                        <input type="checkbox"> Lưu đăng nhập
                    </label>
                    <p>Không có tài khoản ?<br><a href="<?= ROOT_URL . '?ctl=signup' ?>">Tạo một tài khoản</a></p>
                </div>
                <button type="submit" class="subscribe-btn">LOGIN</button>
            </form>

        </div>
        <p name="responseMsg" class="response-message"></p>
    </div>
    



</body>

</html>