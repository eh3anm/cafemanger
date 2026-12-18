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
            if ($action === 'add_product') {
                $name = trim((string) ($_POST['name'] ?? ''));
                $category = trim((string) ($_POST['category'] ?? ''));
                $price = (float) ($_POST['price'] ?? 0);
                $descrip = trim((string) ($_POST['descrip'] ?? ''));

                $stmt = $conn->prepare('CALL add_product(?, ?, ?, ?)');
                $stmt->bind_param('ssds', $name, $category, $price, $descrip);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'محصول با موفقیت اضافه شد.';
                $status = 'success';
            } elseif ($action === 'edit_product') {
                $id = (int) ($_POST['id'] ?? 0);
                $name = trim((string) ($_POST['name'] ?? ''));
                $category = trim((string) ($_POST['category'] ?? ''));
                $price = (float) ($_POST['price'] ?? 0);
                $descrip = trim((string) ($_POST['descrip'] ?? ''));

                $stmt = $conn->prepare('CALL edit_product(?, ?, ?, ?, ?)');
                $stmt->bind_param('issds', $id, $name, $category, $price, $descrip);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'محصول با موفقیت ویرایش شد.';
                $status = 'success';
            } elseif ($action === 'delete_product') {
                $id = (int) ($_POST['id'] ?? 0);
                $stmt = $conn->prepare('CALL delete_product(?)');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                drain_results($conn);
                $message = 'محصول با موفقیت حذف شد.';
                $status = 'success';
            }
        } catch (Throwable $ex) {
            $message = 'خطا در عملیات: ' . $ex->getMessage();
            $status = 'error';
        }
    }
}

$products = fetch_proc($conn, 'CALL get_product()');
$conn->close();

render_page_start('مدیریت محصولات', 'product');
?>
<div class="page-header">
  <div>
    <h1>مدیریت محصولات</h1>
    <p>افزودن، ویرایش و قیمت‌گذاری آیتم‌های منوی کافه</p>
  </div>
</div>

<?php render_flash($message, $status); ?>

<div class="card-panel">
  <div class="card-panel-header"><h2>افزودن محصول جدید</h2></div>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="add_product">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="name" class="form-label">نام محصول</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="مثلاً لته کارامل" required>
      </div>
      <div class="col-md-4">
        <label for="category" class="form-label">دسته‌بندی</label>
        <input type="text" class="form-control" id="category" name="category" placeholder="قهوه گرم / نوشیدنی سرد / کیک" required>
      </div>
      <div class="col-md-4">
        <label for="price" class="form-label">قیمت (تومان)</label>
        <input type="number" min="0" class="form-control" id="price" name="price" required>
      </div>
      <div class="col-12">
        <label for="descrip" class="form-label">توضیحات</label>
        <input type="text" class="form-control" id="descrip" name="descrip" placeholder="شرح کوتاه ترکیبات محصول" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3"><i class="fa-solid fa-plus me-1"></i> ثبت محصول</button>
  </form>
</div>

<div class="card-panel">
  <div class="card-panel-header">
    <h2>فهرست محصولات (<?php echo count($products); ?>)</h2>
    <input id="prodSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="جستجو در محصولات..." oninput="filterTable('prodSearch','prodTable')">
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="prodTable">
      <thead>
        <tr>
          <th>#</th>
          <th>نام محصول</th>
          <th>دسته‌بندی</th>
          <th>قیمت</th>
          <th>توضیحات</th>
          <th class="text-center">عملیات</th>
        </tr>
      </thead>
      <tbody>
      <?php if (count($products) > 0): ?>
        <?php foreach ($products as $prod): ?>
          <tr>
            <td><?php echo e($prod['productID']); ?></td>
            <td class="fw-semibold"><?php echo e($prod['name']); ?></td>
            <td><span class="badge text-bg-light border"><?php echo e($prod['category']); ?></span></td>
            <td class="fw-bold"><?php echo number_format((float) $prod['price']); ?> تومان</td>
            <td class="text-muted"><?php echo e($prod['descrip']); ?></td>
            <td class="text-center text-nowrap">
              <button type="button" class="icon-btn edit-btn me-1" data-record="<?php echo e(json_encode($prod, JSON_UNESCAPED_UNICODE)); ?>" onclick="openEditModal(JSON.parse(this.dataset.record))">
                <i class="fa-solid fa-pen"></i>
              </button>
              <form method="POST" action="" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_product">
                <input type="hidden" name="id" value="<?php echo e($prod['productID']); ?>">
                <button type="submit" class="icon-btn delete-btn" onclick="return confirm('آیا از حذف این محصول مطمئن هستید؟')">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">هیچ محصولی ثبت نشده است.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="modal-overlay" onclick="closeEditModal()"></div>
<div class="custom-modal" id="edit-modal">
  <h5 class="fw-bold mb-3">ویرایش محصول</h5>
  <form method="POST" action="">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="edit_product">
    <input type="hidden" name="id" id="edit-id">
    <div class="mb-2"><label class="form-label">نام محصول</label><input type="text" class="form-control" id="edit-name" name="name" required></div>
    <div class="mb-2"><label class="form-label">دسته‌بندی</label><input type="text" class="form-control" id="edit-category" name="category" required></div>
    <div class="mb-2"><label class="form-label">قیمت (تومان)</label><input type="number" min="0" class="form-control" id="edit-price" name="price" required></div>
    <div class="mb-3"><label class="form-label">توضیحات</label><input type="text" class="form-control" id="edit-descrip" name="descrip" required></div>
    <div class="d-flex gap-2 justify-content-end">
      <button type="button" class="btn btn-light" onclick="closeEditModal()">لغو</button>
      <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
    </div>
  </form>
</div>

<script>
function openEditModal(product) {
  document.getElementById('edit-id').value = product.productID ?? '';
  document.getElementById('edit-name').value = product.name || '';
  document.getElementById('edit-category').value = product.category || '';
  document.getElementById('edit-price').value = product.price ?? 0;
  document.getElementById('edit-descrip').value = product.descrip || '';
  document.getElementById('edit-modal').classList.add('active');
  document.getElementById('modal-overlay').classList.add('active');
}
</script>
<?php render_page_end(); ?>
