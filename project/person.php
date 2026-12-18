<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/layout.php';

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        $message = 'توکن امنیتی فرم نامعتبر است. لطفاً صفحه را مجدداً بارگذاری کنید.';
        $status = 'error';
    } else {
        $action = (string) $_POST['action'];
        try {
            if ($action === 'add_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $name = trim((string) ($_POST['name'] ?? ''));
                $lastname = trim((string) ($_POST['lastname'] ?? ''));
                $number = trim((string) ($_POST['number'] ?? ''));
                $addres = trim((string) ($_POST['addres'] ?? ''));
                $datereg = trim((string) ($_POST['datereg'] ?? ''));

                if ($id === '' || $name === '' || $lastname === '' || $number === '' || $addres === '' || $datereg === '') {
                    throw new RuntimeException('لطفاً تمامی فیلدها را تکمیل کنید.');
                }
                $stmt = $conn->prepare('CALL add_person(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ssssss', $id, $name, $lastname, $number, $addres, $datereg);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات شخص با موفقیت ثبت شد.';
                $status = 'success';
            } elseif ($action === 'edit_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $name = trim((string) ($_POST['name'] ?? ''));
                $lastname = trim((string) ($_POST['lastname'] ?? ''));
                $number = trim((string) ($_POST['number'] ?? ''));
                $addres = trim((string) ($_POST['addres'] ?? ''));
                $datereg = trim((string) ($_POST['datereg'] ?? ''));

                $stmt = $conn->prepare('CALL edit_person(?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ssssss', $id, $name, $lastname, $number, $addres, $datereg);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'اطلاعات شخص با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_person') {
                $id = trim((string) ($_POST['id'] ?? ''));
                $stmt = $conn->prepare('CALL delete_person(?)');
                $stmt->bind_param('s', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'شخص مورد نظر با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'عملیات انجام نشد: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$persons = fetch_proc($conn, 'CALL get_person()');
$conn->close();

render_page_start('مدیریت اشخاص', 'person');
?>
<div class="page-header">
  <div>
    <h1>مدیریت اشخاص</h1>
    <p>ثبت، ویرایش و حذف اطلاعات پایه اشخاص (مورد استفاده در کارمندان و مشتریان)</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن شخص جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_person">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="id" class="form-label">کد ملی / شناسه</label>
        <input type="text" class="form-control" id="id" name="id" maxlength="10" placeholder="مثلاً 0012345678" required>
      </div>
      <div class="col-md-4">
        <label for="name" class="form-label">نام</label>
        <input type="text" class="form-control" id="name" name="name" required>
      </div>
      <div class="col-md-4">
        <label for="lastname" class="form-label">نام خانوادگی</label>
        <input type="text" class="form-control" id="lastname" name="lastname" required>
      </div>
      <div class="col-md-4">
        <label for="number" class="form-label">شماره تماس</label>
        <input type="text" class="form-control" id="number" name="number" placeholder="09123456789" required>
      </div>
      <div class="col-md-4">
        <label for="addres" class="form-label">آدرس</label>
        <input type="text" class="form-control" id="addres" name="addres" required>
      </div>
      <div class="col-md-4">
        <label for="datereg" class="form-label">تاریخ ثبت</label>
        <input type="date" class="form-control" id="datereg" name="datereg" value="<?php echo date('Y-m-d'); ?>" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت شخص</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست اشخاص (<?php echo count($persons); ?>)</h2>
    <input id="personSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در اشخاص..." oninput="filterTable('personSearch','personsTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="personsTable">
      <thead>
        <tr>
          <th>کد ملی</th>
          <th>نام</th>
          <th>نام خانوادگی</th>
          <th>شماره تماس</th>
          <th>آدرس</th>
          <th>تاریخ ثبت</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($persons) > 0): ?>
        <?php foreach ($persons as $person): ?>
          <tr>
            <td dir="ltr" class="text-end fw-semibold"><?php echo e($person['personID']); ?></td>
            <td><?php echo e($person['name']); ?></td>
            <td><?php echo e($person['lastname']); ?></td>
            <td dir="ltr" class="text-end"><?php echo e($person['number']); ?></td>
            <td><?php echo e($person['addres']); ?></td>
            <td><?php echo e($person['datereg']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($person, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_person">
                <input type="hidden" name="id" value="<?php echo e($person['personID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این شخص مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">هیچ شخصی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش اطلاعات شخص</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_person">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام</label><input type="text" class="form-control" id="edit-name" name="name" required></div>
    <div class="mb-2"><label class="form-label">نام خانوادگی</label><input type="text" class="form-control" id="edit-lastname" name="lastname" required></div>
    <div class="mb-2"><label class="form-label">شماره تماس</label><input type="text" class="form-control" id="edit-number" name="number" required></div>
    <div class="mb-2"><label class="form-label">آدرس</label><input type="text" class="form-control" id="edit-addres" name="addres" required></div>
    <div class="mb-3"><label class="form-label">تاریخ ثبت</label><input type="date" class="form-control" id="edit-datereg" name="datereg" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(person) {
  document.getElementById('edit-id').value = person.personID || '';
  document.getElementById('edit-name').value = person.name || '';
  document.getElementById('edit-lastname').value = person.lastname || '';
  document.getElementById('edit-number').value = person.number || '';
  document.getElementById('edit-addres').value = person.addres || '';
  document.getElementById('edit-datereg').value = person.datereg || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
