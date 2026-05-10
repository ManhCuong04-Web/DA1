<?php include_once ROOT_DIR . "views/admin/header.php" ?>
<div class="content-wrapper">

    <section class="content">
        <div class="card">
            <div class="card-body">
                <?php if ($message != '') : ?>
                    <div class="mt-3 mb-3 alert alert-success">
                        <?= $message ?>
                    </div>
                <?php endif ?>
                <form class="mt-3" action="<?= ADMIN_URL . '?ctl=updatedm' ?>" method="post">
                    <div class="mb-3">
                        <label for="">Tên sản danh mục</label>
                        <input type="text" name="cate_name" value="<?= $category['cate_name'] ?>" class="form-control">
                    </div>
                    <input type="hidden" name="id" value="<?= $category['id'] ?>">
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

</div>
<?php include_once ROOT_DIR . "views/admin/footer.php" ?>