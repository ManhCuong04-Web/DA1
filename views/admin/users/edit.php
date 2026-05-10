<?php include_once ROOT_DIR . "views/admin/header.php" ?>

<h2>Chi tiết người dùng</h2>
<style>
    .user-detail {
        max-width: 600px;
        margin-top: 20px;
        font-family: Arial, sans-serif;
    }

    .user-detail label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }

    .user-detail span {
        display: inline-block;
        margin-top: 5px;
    }
</style>

<div class="user-detail">
    <label>ID:</label>
    <span><?= $user['id'] ?></span>

    <label>Họ tên:</label>
    <span><?= $user['full_name'] ?></span>

    <label>Email:</label>
    <span><?= $user['email'] ?></span>

    <label>Điện thoại:</label>
    <span><?= $user['phone'] ?></span>

    <label>Địa chỉ:</label>
    <span><?= $user['address'] ?></span>

    <label>Quyền:</label>
    <span><?= ucfirst($user['role']) ?></span>

    <label>Ngày tạo:</label>
    <span><?= $user['created_at'] ?></span>

    <label>Cập nhật lúc:</label>
    <span><?= $user['updated_at'] ?></span>
</div>

<?php include_once ROOT_DIR . "views/admin/footer.php" ?>
