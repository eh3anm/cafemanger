<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/layout.php';

$counts = [
    'persons'   => (int) $conn->query('SELECT COUNT(*) AS c FROM person')->fetch_assoc()['c'],
    'employees' => (int) $conn->query('SELECT COUNT(*) AS c FROM employe')->fetch_assoc()['c'],
    'customers' => (int) $conn->query('SELECT COUNT(*) AS c FROM customer')->fetch_assoc()['c'],
    'products'  => (int) $conn->query('SELECT COUNT(*) AS c FROM product')->fetch_assoc()['c'],
    'orders'    => (int) $conn->query('SELECT COUNT(*) AS c FROM orderr')->fetch_assoc()['c'],
];

$allOrders = fetch_proc($conn, 'CALL get_order_withdetail()');
$recentOrders = array_slice($allOrders, 0, 5);
$totalRevenue = 0;
$paymentMix = [];
foreach ($allOrders as $ord) {
    $val = (int) ($ord['product_prices'] ?? 0);
    $totalRevenue += $val;
    $method = (string) ($ord['peymethod'] ?: 'سایر');
    $paymentMix[$method] = ($paymentMix[$method] ?? 0) + $val;
}
arsort($paymentMix);
$conn->close();

render_page_start('داشبورد مدیریت', 'home');
?>
<div class="page-header">
  <div>
    <h1>داشبورد رُستری و مدیریت کافه</h1>
    <p>نمای زنده فروش، ترکیب روش‌های پرداخت، منو و سفارش‌های ثبت‌شده در MySQL</p>
  </div>
  <a href="order.php" class="btn btn-primary">
    <i class="fa-solid fa-plus me-1"></i> ثبت سفارش جدید
  </a>
</div>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-icon kpi-teal"><i class="fa-solid fa-sack-dollar"></i></div>
    <div>
      <div class="kpi-label">مجموع فروش سفارش‌ها</div>
      <div class="kpi-value"><?php echo number_format($totalRevenue); ?> <small class="fs-6 fw-normal text-muted">تومان</small></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-amber"><i class="fa-solid fa-receipt"></i></div>
    <div>
      <div class="kpi-label">تعداد سفارش‌ها</div>
      <div class="kpi-value"><?php echo number_format($counts['orders']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-indigo"><i class="fa-solid fa-mug-hot"></i></div>
    <div>
      <div class="kpi-label">محصولات منو</div>
      <div class="kpi-value"><?php echo number_format($counts['products']); ?></div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon kpi-sky"><i class="fa-solid fa-address-card"></i></div>
    <div>
      <div class="kpi-label">مشتریان / کارمندان</div>
      <div class="kpi-value"><?php echo number_format($counts['customers']); ?> / <?php echo number_format($counts['employees']); ?></div>
    </div>
  </div>
</div>

<div class="split-row">
  <div class="card-panel mb-0">
    <div class="card-panel-header">
      <h2>دسترسی سریع به ماژول‌ها</h2>
    </div>
    <div class="quick-grid">
      <a class="quick-card" href="person.php">
        <div class="kpi-icon kpi-sky"><i class="fa-solid fa-users"></i></div>
        <div><div class="fw-bold">اشخاص</div><small class="text-muted"><?php echo $counts['persons']; ?> پرونده</small></div>
      </a>
      <a class="quick-card" href="employe.php">
        <div class="kpi-icon kpi-rose"><i class="fa-solid fa-user-tie"></i></div>
        <div><div class="fw-bold">کارمندان</div><small class="text-muted"><?php echo $counts['employees']; ?> نفر فعال</small></div>
      </a>
      <a class="quick-card" href="customer.php">
        <div class="kpi-icon kpi-teal"><i class="fa-solid fa-address-card"></i></div>
        <div><div class="fw-bold">مشتریان</div><small class="text-muted"><?php echo $counts['customers']; ?> عضو</small></div>
      </a>
      <a class="quick-card" href="product.php">
        <div class="kpi-icon kpi-indigo"><i class="fa-solid fa-mug-hot"></i></div>
        <div><div class="fw-bold">محصولات</div><small class="text-muted"><?php echo $counts['products']; ?> آیتم</small></div>
      </a>
      <a class="quick-card" href="order.php">
        <div class="kpi-icon kpi-amber"><i class="fa-solid fa-receipt"></i></div>
        <div><div class="fw-bold">سفارشات</div><small class="text-muted"><?php echo $counts['orders']; ?> فاکتور</small></div>
      </a>
    </div>
  </div>

  <div class="card-panel mb-0">
    <div class="card-panel-header">
      <h2>سهم فروش به تفکیک روش پرداخت</h2>
    </div>
    <?php if ($totalRevenue > 0): ?>
      <?php foreach ($paymentMix as $method => $amount):
          $pct = round(($amount / $totalRevenue) * 100);
      ?>
        <div class="payment-row">
          <div class="payment-meta">
            <span><?php echo e($method); ?></span>
            <span><?php echo number_format($amount); ?> تومان <small class="text-muted fw-normal">(<?php echo $pct; ?>٪)</small></span>
          </div>
          <div class="payment-track">
            <div class="payment-fill" style="width: <?php echo $pct; ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-muted small mb-0">داده‌ای برای نمایش تفکیک پرداخت وجود ندارد.</p>
    <?php endif; ?>
  </div>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>آخرین سفارش‌های ثبت‌شده</h2>
    <a href="order.php" class="btn btn-sm btn-outline-secondary rounded-3">مشاهده همه</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>تاریخ</th>
          <th>مشتری</th>
          <th>کارمند ثبت‌کننده</th>
          <th>محصولات</th>
          <th>روش پرداخت</th>
          <th>وضعیت</th>
          <th>مبلغ کل</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($recentOrders) > 0): ?>
        <?php foreach ($recentOrders as $ord): ?>
          <tr>
            <td class="fw-semibold">#<?php echo e($ord['orderID']); ?></td>
            <td class="text-muted"><?php echo e($ord['datetime']); ?></td>
            <td class="fw-semibold"><?php echo e($ord['customer_name']); ?></td>
            <td><?php echo e($ord['employee_name']); ?></td>
            <td><?php echo e($ord['product_names'] ?: '—'); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($ord['peymethod']); ?></span></td>
            <td><span class="badge rounded-pill text-bg-success px-3"><?php echo e($ord['status']); ?></span></td>
            <td class="fw-bold"><?php echo number_format((int) $ord['product_prices']); ?> تومان</td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">هنوز سفارشی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php render_page_end(); ?>
