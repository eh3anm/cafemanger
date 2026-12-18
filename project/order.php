<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/layout.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        $message = 'توکن امنیتی فرم نامعتبر است.';
        $status = 'error';
    } else {
        $action = (string) $_POST['action'];
        try {
            if ($action === 'add_order') {
                $datetime = trim((string) ($_POST['datetime'] ?? ''));
                $orderStatus = trim((string) ($_POST['statuss'] ?? ''));
                $peymethod = trim((string) ($_POST['peymentmet'] ?? ''));
                $cusid = trim((string) ($_POST['cusid'] ?? ''));
                $empid = trim((string) ($_POST['empid'] ?? ''));
                $selectedProducts = array_map('intval', (array) ($_POST['products'] ?? []));

                if (count($selectedProducts) === 0) {
                    throw new RuntimeException('لطفاً حداقل یک محصول برای سفارش انتخاب کنید.');
                }

                $conn->begin_transaction();
                try {
                    $stmt = $conn->prepare('INSERT INTO orderr (datetime, status, peymethod, cusid, empid) VALUES (?, ?, ?, ?, ?)');
                    $stmt->bind_param('sssss', $datetime, $orderStatus, $peymethod, $cusid, $empid);
                    $stmt->execute();
                    $orderId = (int) $conn->insert_id;
                    $stmt->close();

                    foreach ($selectedProducts as $productId) {
                        $pStmt = $conn->prepare('CALL add_product_to_order(?, ?)');
                        $pStmt->bind_param('ii', $orderId, $productId);
                        $pStmt->execute();
                        $pStmt->close();
                        drain_results($conn);
                    }
                    $conn->commit();
                    $message = 'سفارش جدید با موفقیت ثبت شد.';
                    $status = 'success';
                } catch (Throwable $txErr) {
                    $conn->rollback();
                    throw $txErr;
                }
            } elseif ($action === 'edit_order') {
                $id = (int) ($_POST['id'] ?? 0);
                $datetime = trim((string) ($_POST['datetime'] ?? ''));
                $orderStatus = trim((string) ($_POST['statuss'] ?? ''));
                $peymethod = trim((string) ($_POST['peymentmet'] ?? ''));
                $cusid = trim((string) ($_POST['cusid'] ?? ''));
                $empid = trim((string) ($_POST['empid'] ?? ''));
                $selectedProducts = array_map('intval', (array) ($_POST['products'] ?? []));

                $conn->begin_transaction();
                try {
                    $stmt = $conn->prepare('CALL edit_order(?, ?, ?, ?, ?, ?)');
                    $stmt->bind_param('isssss', $id, $datetime, $orderStatus, $peymethod, $cusid, $empid);
                    $stmt->execute();
                    $stmt->close();
                    drain_results($conn);

                    $delStmt = $conn->prepare('DELETE FROM order_detail WHERE orderrID = ?');
                    $delStmt->bind_param('i', $id);
                    $delStmt->execute();
                    $delStmt->close();

                    foreach ($selectedProducts as $productId) {
                        $pStmt = $conn->prepare('CALL add_product_to_order_detail(?, ?)');
                        $pStmt->bind_param('ii', $id, $productId);
                        $pStmt->execute();
                        $pStmt->close();
                        drain_results($conn);
                    }
                    $conn->commit();
                    $message = 'اطلاعات سفارش با موفقیت ویرایش شد.';
                    $status = 'success';
                } catch (Throwable $txErr) {
                    $conn->rollback();
                    throw $txErr;
                }
            } elseif ($action === 'delete_order') {
                $id = (int) ($_POST['id'] ?? 0);
                $conn->begin_transaction();
                try {
                    $d1 = $conn->prepare('CALL delete_orderdetail_withorderid(?)');
                    $d1->bind_param('i', $id);
                    $d1->execute();
                    $d1->close();
                    drain_results($conn);

                    $d2 = $conn->prepare('CALL delete_order_byid(?)');
                    $d2->bind_param('i', $id);
                    $d2->execute();
                    $d2->close();
                    drain_results($conn);

                    $conn->commit();
                    $message = 'سفارش مورد نظر با موفقیت حذف شد.';
                    $status = 'success';
                } catch (Throwable $txErr) {
                    $conn->rollback();
                    throw $txErr;
                }
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$customers = fetch_proc($conn, 'CALL get_customer_order()');
$employes = fetch_proc($conn, 'CALL get_employe_order()');
$products = fetch_proc($conn, 'CALL get_product_order()');
$orders = fetch_proc($conn, 'CALL get_order_withdetail()');
$conn->close();

render_page_start('مدیریت سفارشات', 'order');
?>
<div class="page-header">
  <div>
    <h1>مدیریت سفارشات</h1>
    <p>ثبت سفارش‌های چندمحصولی با تراکنش اتمیک MySQL و محاسبه خودکار جمع فاکتور</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>ثبت سفارش جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_order">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="datetime" class="form-label">تاریخ سفارش</label>
        <input type="date" class="form-control" id="datetime" name="datetime" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
      <div class="col-md-4">
        <label for="statuss" class="form-label">وضعیت</label>
        <select class="form-select" id="statuss" name="statuss" required>
          <option value="در انتظار">در انتظار</option>
          <option value="در حال آماده‌سازی">در حال آماده‌سازی</option>
          <option value="تحویل شده">تحویل شده</option>
          <option value="پرداخت شده">پرداخت شده</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="peymentmet" class="form-label">روش پرداخت</label>
        <select class="form-select" id="peymentmet" name="peymentmet" required>
          <option value="کارتخوان">کارتخوان</option>
          <option value="نقدی">نقدی</option>
          <option value="آنلاین">آنلاین</option>
        </select>
      </div>
      <div class="col-md-6">
        <label for="cusid" class="form-label">مشتری</label>
        <select class="form-select" id="cusid" name="cusid" required>
          <option value="">انتخاب مشتری...</option>
          <?php foreach ($customers as $c): ?>
            <option value="<?php echo e($c['cusID']); ?>"><?php echo e($c['name'] . ' ' . $c['lastname'] . ' (' . $c['cusID'] . ')'); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label for="empid" class="form-label">کارمند ثبت‌کننده</label>
        <select class="form-select" id="empid" name="empid" required>
          <option value="">انتخاب کارمند...</option>
          <?php foreach ($employes as $emp): ?>
            <option value="<?php echo e($emp['empID']); ?>"><?php echo e($emp['name'] . ' ' . $emp['lastname'] . ' — ' . $emp['position']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label d-block">انتخاب محصولات</label>
        <div class="product-checks">
          <?php foreach ($products as $p): ?>
            <label class="product-pill">
              <input type="checkbox" class="form-check-input m-0" name="products[]" value="<?php echo e($p['productID']); ?>">
              <span><?php echo e($p['name']); ?> <small class="text-muted">(<?php echo number_format((float) $p['price']); ?> ت)</small></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت سفارش</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست سفارشات (<?php echo count($orders); ?>)</h2>
    <input id="ordSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در سفارشات..." oninput="filterTable('ordSearch','ordTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="ordTable">
      <thead>
        <tr>
          <th>#</th>
          <th>تاریخ</th>
          <th>مشتری</th>
          <th>کارمند</th>
          <th>محصولات</th>
          <th>مبلغ کل</th>
          <th>پرداخت</th>
          <th>وضعیت</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($orders) > 0): ?>
        <?php foreach ($orders as $ord): ?>
          <tr>
            <td><?php echo e($ord['orderID']); ?></td>
            <td><?php echo e($ord['datetime']); ?></td>
            <td class="fw-semibold"><?php echo e($ord['customer_name']); ?></td>
            <td><?php echo e($ord['employee_name']); ?></td>
            <td><?php echo e($ord['product_names'] ?: '—'); ?></td>
            <td class="fw-bold"><?php echo number_format((float) $ord['product_prices']); ?> تومان</td>
            <td><span class="badge text-bg-light border"><?php echo e($ord['peymethod']); ?></span></td>
            <td><span class="badge text-bg-success"><?php echo e($ord['status']); ?></span></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($ord, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_order">
                <input type="hidden" name="id" value="<?php echo e($ord['orderID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این سفارش مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="9" class="text-center text-muted py-4">هیچ سفارشی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش سفارش</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_order">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">تاریخ</label><input type="date" class="form-control" id="edit-datetime" name="datetime" required></div>
    <div class="mb-2">
      <label class="form-label">وضعیت</label>
      <select class="form-select" id="edit-statuss" name="statuss" required>
        <option value="در انتظار">در انتظار</option>
        <option value="در حال آماده‌سازی">در حال آماده‌سازی</option>
        <option value="تحویل شده">تحویل شده</option>
        <option value="پرداخت شده">پرداخت شده</option>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">روش پرداخت</label>
      <select class="form-select" id="edit-peymentmet" name="peymentmet" required>
        <option value="کارتخوان">کارتخوان</option>
        <option value="نقدی">نقدی</option>
        <option value="آنلاین">آنلاین</option>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">مشتری</label>
      <select class="form-select" id="edit-cusid" name="cusid" required>
        <?php foreach ($customers as $c): ?>
          <option value="<?php echo e($c['cusID']); ?>"><?php echo e($c['name'] . ' ' . $c['lastname']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label">کارمند</label>
      <select class="form-select" id="edit-empid" name="empid" required>
        <?php foreach ($employes as $emp): ?>
          <option value="<?php echo e($emp['empID']); ?>"><?php echo e($emp['name'] . ' ' . $emp['lastname']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label d-block">محصولات</label>
      <div class="product-checks">
        <?php foreach ($products as $p): ?>
          <label class="product-pill">
            <input type="checkbox" class="form-check-input m-0 edit-product" name="products[]" value="<?php echo e($p['productID']); ?>">
            <span><?php echo e($p['name']); ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(order) {
  document.getElementById('edit-id').value = order.orderID ?? '';
  document.getElementById('edit-datetime').value = order.datetime || '';
  document.getElementById('edit-statuss').value = order.status || 'در انتظار';
  document.getElementById('edit-peymentmet').value = order.peymethod || 'کارتخوان';
  document.getElementById('edit-cusid').value = order.cusid || '';
  document.getElementById('edit-empid').value = order.empid || '';

  const selectedIds = String(order.product_ids || '').split(',').map(s => s.trim()).filter(Boolean);
  document.querySelectorAll('.edit-product').forEach((cb) => {
    cb.checked = selectedIds.includes(String(cb.value));
  });

  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
