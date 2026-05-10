<?php include_once ROOT_DIR . "views/admin/header.php" ?>

<h2>Thêm người dùng mới</h2>

<style>
    .user-form {
        max-width: 600px;
        margin-top: 20px;
        font-family: Arial, sans-serif;
    }

    .user-form label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }

    .user-form input,
    .user-form select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        box-sizing: border-box;
    }

    .user-form button {
        margin-top: 20px;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        border: none;
        cursor: pointer;
    }

    .user-form button:hover {
        background-color: #0056b3;
    }
</style>

<form action="<?= ROOT_URL ?>admin/user/store" method="post" class="user-form">
    <label>Họ tên:</label>
    <input type="text" name="full_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Điện thoại:</label>
    <input type="text" name="phone" required>

    <label>Địa chỉ:</label>
    <input type="text" name="address">

    <label>Quyền:</label>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select>

    <label>Mật khẩu:</label>
    <input type="password" name="password" required>

    <button type="submit">Thêm người dùng</button>
</form>

<?php include_once ROOT_DIR . "views/admin/footer.php" ?>
