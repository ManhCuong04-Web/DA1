<?php include_once ROOT_DIR . "views/clients/header.php"; ?>

<div class="container py-4">
  <div class="card shadow-sm border-left-danger">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Hộp thư cảnh cáo</h4>
      <small class="text-white-50">Kiểm tra các thông báo vi phạm</small>
    </div>

    <div class="card-body">
      <?php if (empty($warnings)): ?>
        <div class="alert alert-success d-flex align-items-center" role="alert">
          <i class="fas fa-check-circle me-2"></i>
          ✅ Bạn chưa có cảnh cáo nào. Tiếp tục duy trì hành vi tích cực!
        </div>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($warnings as $w): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-exclamation-circle text-danger me-2"></i>
                <?= htmlspecialchars($w['message']) ?>
              </div>
              <span class="badge bg-secondary"><?= date('d/m/Y H:i', strtotime($w['created_at'])) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include_once ROOT_DIR . "views/clients/footer.php"; ?>
