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
            if ($action === 'add_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $position = trim((string) ($_POST['position'] ?? ''));
                $salary = (float) ($_POST['salary'] ?? 0);
                $datehir = trim((string) ($_POST['datehir'] ?? ''));
                $accnumber = (int) ($_POST['accnumber'] ?? 0);

                $stmt = $conn->prepare('CALL add_employe(?, ?, ?, ?, ?)');
                $stmt->bind_param('ssdsi', $id, $position, $salary, $datehir, $accnumber);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات کارمند با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $position = trim((string) ($_POST['position'] ?? ''));
                $salary = (float) ($_POST['salary'] ?? 0);
                $datehir = trim((string) ($_POST['datehir'] ?? ''));
                $accnumber = (int) ($_POST['accnumber'] ?? 0);

                $stmt = $conn->prepare('CALL edit_employe(?, ?, ?, ?, ?)');
                $stmt->bind_param('ssdsi', $id, $position, $salary, $datehir, $accnumber);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات کارمند با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_employee') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL delete_employe(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات کارمند با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$employees = fetch_proc($conn, 'CALL get_employe()');
$persons = fetch_proc($conn, 'CALL get_person_emp()');
$conn->close();

render_page_start('مدیریت کارمندان', 'employe');
?>
<div class="page-header">
  <div>
    <h1>مدیریت کارمندان</h1>
    <p>تخصیص نقش، حقوق و شماره حساب به اشخاص ثبت‌شده</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن کارمند جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_employee">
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
      <div class="col-md-6">
        <label for="position" class="form-label">سمت شغلی</label>
        <input type="text" class="form-control" id="position" name="position" placeholder="مثلاً باریستا / صندوقدار" required>
      </div>
      <div class="col-md-4">
        <label for="salary" class="form-label">حقوق (تومان)</label>
        <input type="number" min="0" class="form-control" id="salary" name="salary" required>
      </div>
      <div class="col-md-4">
        <label for="datehir" class="form-label">تاریخ استخدام</label>
        <input type="date" class="form-control" id="datehir" name="datehir" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
      <div class="col-md-4">
        <label for="accnumber" class="form-label">شماره حساب</label>
        <input type="number" min="0" class="form-control" id="accnumber" name="accnumber" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت کارمند</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست کارمندان (<?php echo count($employees); ?>)</h2>
    <input id="empSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در کارمندان..." oninput="filterTable('empSearch','empTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="empTable">
      <thead>
        <tr>
          <th>شناسه</th>
          <th>نام و نام خانوادگی</th>
          <th>سمت</th>
          <th>حقوق</th>
          <th>تاریخ استخدام</th>
          <th>شماره حساب</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($employees) > 0): ?>
        <?php foreach ($employees as $emp): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($emp['empID']); ?></td>
            <td class="fw-semibold"><?php echo e($emp['name'] . ' ' . $emp['lastname']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($emp['position']); ?></span></td>
            <td><?php echo number_format((float) $emp['salary']); ?> تومان</td>
            <td><?php echo e($emp['datehir']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($emp['accnumber']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($emp, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_employee">
                <input type="hidden" name="id" value="<?php echo e($emp['empID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این کارمند مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">هیچ کارمندی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات کارمند</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_employee">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام کارمند</label><input type="text" class="form-control" id="edit-fullname" readonly></div>
    <div class="mb-2"><label class="form-label">سمت</label><input type="text" class="form-control" id="edit-position" name="position" required></div>
    <div class="mb-2"><label class="form-label">حقوق (تومان)</label><input type="number" min="0" class="form-control" id="edit-salary" name="salary" required></div>
    <div class="mb-2"><label class="form-label">تاریخ استخدام</label><input type="date" class="form-control" id="edit-datehir" name="datehir" required></div>
    <div class="mb-3"><label class="form-label">شماره حساب</label><input type="number" min="0" class="form-control" id="edit-accnumber" name="accnumber" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(employee) {
  document.getElementById('edit-id').value = employee.empID || '';
  document.getElementById('edit-fullname').value = (employee.name || '') + ' ' + (employee.lastname || '');
  document.getElementById('edit-position').value = employee.position || '';
  document.getElementById('edit-salary').value = employee.salary ?? '';
  document.getElementById('edit-datehir').value = employee.datehir || '';
  document.getElementById('edit-accnumber').value = employee.accnumber ?? '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
