<?php include_once ROOT_DIR . "views/admin/header.php" ?>
<div class="content-wrapper">

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="<?= ADMIN_URL . '?ctl=storedm' ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="">Tên sản phẩm danh mục</label>
                        <input type="text" name="cate_name" id="" class="form-control">
                        <?php
                        // Lấy thông báo lỗi từ tham số 'error' trên URL
                        if (isset($_GET['error'])) {
                            $error_message = urldecode($_GET['error']);
                            echo '<div class="alert alert-danger mt-2">' . htmlspecialchars($error_message) . '</div>';
                        }
                        ?>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Thêm mới</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>
<?php include_once ROOT_DIR . "views/admin/footer.php" ?>