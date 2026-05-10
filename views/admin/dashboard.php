<?php


include_once ROOT_DIR . "views/admin/header.php"
 ?>

<?php

// Kiểm tra quyền admin

if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
  echo "🚫 Bạn không có quyền truy cập trang này.";
  exit();
}
?>


<!-- Content Wrapper -->
<div class="content-wrapper">
  <!-- Content Header -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Stats boxes -->
      <div class="row">
        <?php
        $stats = [
          ['count' => $productCount, 'text' => 'Tổng sản phẩm', 'bg' => 'bg-info', 'icon' => 'ion ion-bag', 'link' => '?ctl=listsp'],
          ['count' => $orderCount, 'text' => 'Tổng đơn hàng', 'bg' => 'bg-success', 'icon' => 'ion ion-stats-bars', 'link' => '?ctl=admin-orders'],
          ['count' => $userCount, 'text' => 'Tổng người dùng', 'bg' => 'bg-warning', 'icon' => 'ion ion-person-add', 'link' => '?ctl=listuser'],
          ['count' => number_format($totalRevenue, 0, ',', '.') . 'đ', 'text' => 'Tổng doanh thu', 'bg' => 'bg-danger', 'icon' => 'ion ion-cash', 'link' => '?ctl=admin-orders']
        ];
        foreach ($stats as $s): ?>
          <div class="col-lg-3 col-6">
            <div class="small-box <?= $s['bg'] ?>">
              <div class="inner">
                <h3><?= $s['count'] ?></h3>
                <p><?= $s['text'] ?></p>
              </div>
              <div class="icon"><i class="<?= $s['icon'] ?>"></i></div>
              <a href="<?= $s['link'] ?>" class="small-box-footer">Xem thêm <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Revenue by time -->
      <div class="row">
        <div class="col-lg-4 col-12">
          <div class="small-box bg-primary">
            <div class="inner">
              <h4><?= number_format($revenueToday, 0, ',', '.') ?>đ</h4>
              <p>Doanh thu hôm nay</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-day"></i></div>
          </div>
        </div>
        <div class="col-lg-4 col-12">
          <div class="small-box bg-success">
            <div class="inner">
              <h4><?= number_format($revenueWeek, 0, ',', '.') ?>đ</h4>
              <p>Doanh thu tuần này</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-week"></i></div>
          </div>
        </div>
        <div class="col-lg-4 col-12">
          <div class="small-box bg-warning">
            <div class="inner">
              <h4><?= number_format($revenueMonth, 0, ',', '.') ?>đ</h4>
              <p>Doanh thu tháng này</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
          </div>
        </div>
      </div>

      <!-- Revenue chart -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">📈 Biểu đồ doanh thu theo ngày / tuần / tháng</h3>
        </div>
        <div class="card-body">
          <canvas id="revenueChart" height="120"></canvas>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Chart.js -->
<script src="plugins/chart.js/Chart.min.js"></script>
<script>
  window.onload = function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?= json_encode(array_column($chartDataDay, 'date')) ?>,
        datasets: [{
            label: 'Theo Ngày',
            data: <?= json_encode(array_column($chartDataDay, 'revenue')) ?>,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'transparent',
            fill: false,
            tension: 0.4
          },
          {
            label: 'Theo Tuần',
            data: <?= json_encode(array_column($chartDataWeek, 'revenue')) ?>,
            borderColor: 'rgba(255, 159, 64, 1)',
            backgroundColor: 'transparent',
            fill: false,
            tension: 0.4
          },
          {
            label: 'Theo Tháng',
            data: <?= json_encode(array_column($chartDataMonth, 'revenue')) ?>,
            borderColor: 'rgba(153, 102, 255, 1)',
            backgroundColor: 'transparent',
            fill: false,
            tension: 0.4
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {
              color: '#000'
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return value.toLocaleString('vi-VN') + 'đ';
              }
            }
          }
        }
      }
    });
  };
</script>

<?php include_once ROOT_DIR . "views/admin/footer.php" ?>