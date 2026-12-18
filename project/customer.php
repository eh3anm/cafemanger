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
            if ($action === 'add_customer') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $credit = (float) ($_POST['credit'] ?? 0);
                $datepur = trim((string) ($_POST['datepur'] ?? ''));
                $purcount = (int) ($_POST['purcount'] ?? 0);

                $stmt = $conn->prepare('CALL add_customer(?, ?, ?, ?)');
                $stmt->bind_param('sdsi', $id, $credit, $datepur, $purcount);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات مشتری با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_customer') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $credit = (float) ($_POST['credit'] ?? 0);
                $datepur = trim((string) ($_POST['datepur'] ?? ''));
                $purcount = (int) ($_POST['purcount'] ?? 0);

                $stmt = $conn->prepare('CALL edit_customer(?, ?, ?, ?)');
                $stmt->bind_param('sdsi', $id, $credit, $datepur, $purcount);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات مشتری با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_customer') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL delete_customer(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات مشتری با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$customers = fetch_proc($conn, 'CALL get_customer()');
$persons = fetch_proc($conn, 'CALL get_person_customer()');
$conn->close();

render_page_start('مدیریت مشتریان', 'customer');
?>
<div class="page-header">
  <div>
    <h1>مدیریت مشتریان</h1>
    <p>ثبت اعتبار، تاریخ آخرین خرید و تعداد خرید مشتریان</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن مشتری جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_customer">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="id" class="form-label">انتخاب شخص</label>
        <select class="form-select" id="id" name="id" required>
          <option value="">انتخاب کنید...</option>
          <?php foreach ($persons as $p): ?>
            <option value="<?php echo e($p['personID']); ?>">
              <?php echo e($p['personID'] . ' — ' . $p['name'] . ' ' . $p['lastname'] . ' (' . $p['number'] . ')'); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label for="credit" class="form-label">اعتبار (تومان)</label>
        <input type="number" min="0" class="form-control" id="credit" name="credit" value="0" required>
      </div>
      <div class="col-md-2">
        <label for="datepur" class="form-label">تاریخ خرید</label>
        <input type="date" class="form-control" id="datepur" name="datepur" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
      <div class="col-md-2">
        <label for="purcount" class="form-label">تعداد خرید</label>
        <input type="number" min="0" class="form-control" id="purcount" name="purcount" value="1" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت مشتری</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست مشتریان (<?php echo count($customers); ?>)</h2>
    <input id="cusSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در مشتریان..." oninput="filterTable('cusSearch','cusTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="cusTable">
      <thead>
        <tr>
          <th>شناسه</th>
          <th>نام و نام خانوادگی</th>
          <th>اعتبار</th>
          <th>تاریخ آخرین خرید</th>
          <th>تعداد خرید</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($customers) > 0): ?>
        <?php foreach ($customers as $cus): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($cus['cusID']); ?></td>
            <td class="fw-semibold"><?php echo e($cus['name'] . ' ' . $cus['lastname']); ?></td>
            <td><?php echo number_format((float) $cus['credit']); ?> تومان</td>
            <td><?php echo e($cus['datepur']); ?></td>
            <td><span class="badge text-bg-info"><?php echo e($cus['purcount']); ?></span></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($cus, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_customer">
                <input type="hidden" name="id" value="<?php echo e($cus['cusID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این مشتری مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">هیچ مشتری‌ای ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات مشتری</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_customer">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام مشتری</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">اعتبار (تومان)</label><input type="number" min="0" class="form-control" id="edit-credit" name="credit" required></div>
    <div class="mb-2"><label class="form-label">تاریخ خرید</label><input type="date" class="form-control" id="edit-datepur" name="datepur" required></div>
    <div class="mb-3"><label class="form-label">تعداد خرید</label><input type="number" min="0" class="form-control" id="edit-purcount" name="purcount" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(customer) {
  document.getElementById('edit-id').value = customer.cusID || '';
  document.getElementById('edit-fullname').value = (customer.name || '') + ' ' + (customer.lastname || '');
  document.getElementById('edit-credit').value = customer.credit ?? 0;
  document.getElementById('edit-datepur').value = customer.datepur || '';
  document.getElementById('edit-purcount').value = customer.purcount ?? 0;
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
