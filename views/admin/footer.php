<?php

// Kiểm tra quyền admin

if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
  echo "🚫 Bạn không có quyền truy cập trang này.";
  exit();
}
?>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="d-flex flex-column min-vh-100">
    
    <!-- Wrapper của AdminLTE -->
    <div class="wrapper flex-grow-1">
      <!-- Nội dung chính -->
      <div class="content-wrapper">
        <!-- Các phần content bạn đã có nằm ở đây -->
        <!-- ... -->
      </div>
      <!-- Kết thúc nội dung -->
    </div>

    <!-- Footer nằm ngoài wrapper để cố định dưới cùng -->
    <footer class="bg-dark text-light text-center py-3">
      <div class="container">
        <p>© <?= date('Y') ?> Trang quản trị sản phẩm | Thiết kế bởi Admin</p>
      </div>
    </footer>
    
  </div>

  <!-- REQUIRED SCRIPTS -->
  <!-- jQuery -->
  <script src="<?= ADMIN_ASSET ?>/plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI -->
  <script src="<?= ADMIN_ASSET ?>/plugins/jquery-ui/jquery-ui.min.js"></script>
  <script>$.widget.bridge('uibutton', $.ui.button);</script>
  <script src="<?= ADMIN_ASSET ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/chart.js/Chart.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/sparklines/sparkline.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/jqvmap/jquery.vmap.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/jquery-knob/jquery.knob.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/moment/moment.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/daterangepicker/daterangepicker.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/summernote/summernote-bs4.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
  <script src="<?= ADMIN_ASSET ?>/dist/js/adminlte.js"></script>
  <script src="<?= ADMIN_ASSET ?>/dist/js/demo.js"></script>
  <script src="<?= ADMIN_ASSET ?>/dist/js/pages/dashboard.js"></script>
</body>
</html>
