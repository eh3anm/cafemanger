<?php
declare(strict_types=1);

function render_page_start(string $title, string $active): void
{
    $nav = [
        ['href' => 'index.php',    'key' => 'home',     'icon' => 'fa-chart-pie',     'label' => 'داشبورد'],
        ['href' => 'person.php',   'key' => 'person',   'icon' => 'fa-users',         'label' => 'اشخاص'],
        ['href' => 'employe.php',  'key' => 'employe',  'icon' => 'fa-user-tie',      'label' => 'کارمندان'],
        ['href' => 'customer.php', 'key' => 'customer', 'icon' => 'fa-address-card',  'label' => 'مشتریان'],
        ['href' => 'product.php',  'key' => 'product',  'icon' => 'fa-mug-hot',       'label' => 'محصولات'],
        ['href' => 'order.php',    'key' => 'order',    'icon' => 'fa-receipt',       'label' => 'سفارشات'],
    ];
    ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($title); ?> | مدیریت کافه</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon"><i class="fa-solid fa-mug-saucer"></i></div>
      <div>
        <div class="brand-title">مدیریت کافه</div>
        <div class="brand-sub">Cafe Manager SQL</div>
      </div>
    </div>
    <nav class="nav-list">
      <?php foreach ($nav as $item): ?>
        <a class="nav-link-item <?php echo $active === $item['key'] ? 'active' : ''; ?>" href="<?php echo e($item['href']); ?>">
          <i class="fa-solid <?php echo e($item['icon']); ?>"></i>
          <span><?php echo e($item['label']); ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
      <span>PHP 8 &bull; MySQL Stored Procedures</span>
    </div>
  </aside>
  <main class="main-content">
<?php
}

function render_flash(string $message, string $status): void
{
    if ($message === '') {
        return;
    }
    $cls = $status === 'success' ? 'alert-success' : 'alert-danger';
    $icon = $status === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
    echo '<div class="alert ' . $cls . ' alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">';
    echo '<i class="fa-solid ' . $icon . '"></i>';
    echo '<span>' . e($message) . '</span>';
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
}

function render_page_end(): void
{
    ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;
  const q = input.value.trim().toLowerCase();
  table.querySelectorAll('tbody tr').forEach((row) => {
    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
}
function closeEditModal() {
  const modal = document.getElementById('edit-modal');
  const overlay = document.getElementById('modal-overlay');
  if (modal) modal.classList.remove('active');
  if (overlay) overlay.classList.remove('active');
}
</script>
</body>
</html>
<?php
}
