<?php require_once 'admin-common.php';
$id = (int) ($_GET['id'] ?? $_POST['equipment_id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM equipment WHERE equipment_id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$item) {
    flash('Equipment not found.', 'error');
    header('Location: equipment.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $name = trim($_POST['equipment_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specifications = trim($_POST['specifications'] ?? '');
    $price = (float) ($_POST['price_per_day'] ?? 0);
    $availability = $_POST['availability'] ?? 'Available';
    if ($name === '' || $category === '' || $price <= 0)
        $errors[] = 'Name, category and positive price are required.';
    if (!in_array($availability, ['Available', 'Unavailable'], true))
        $availability = 'Available';
    if (!$errors) {
        try {
            $newImage = save_equipment_image();
            $image = $newImage ?: $item['image'];
            $stmt = mysqli_prepare($conn, 'UPDATE equipment SET equipment_name=?,category=?,description=?,price_per_day=?,availability=?,specifications=?,image=? WHERE equipment_id=?');
            mysqli_stmt_bind_param($stmt, 'sssdsssi', $name, $category, $description, $price, $availability, $specifications, $image, $id);
            if (mysqli_stmt_execute($stmt)) {
                flash('Equipment updated.');
                header('Location: equipment.php');
                exit;
            } else
                $errors[] = 'Update failed.';
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
    }
} else {
    $name = $item['equipment_name'];
    $category = $item['category'];
    $description = $item['description'];
    $specifications = $item['specifications'];
    $price = $item['price_per_day'];
    $availability = $item['availability'];
}
admin_start('Edit Equipment'); ?>
<div class="admin-page-heading">
    <div><span class="eyebrow">INVENTORY</span>
        <h1>Edit equipment</h1>
    </div><a class="btn btn-outline" href="equipment.php">← Back</a>
</div><?php foreach ($errors as $error): ?>
    <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
<form class="form-card admin-form" method="post" enctype="multipart/form-data"><?php csrf_field(); ?><input type="hidden" name="equipment_id"
        value="<?= $id ?>"><label>Equipment name *</label><input name="equipment_name" required
        value="<?= e($name) ?>"><label>Category *</label><input name="category" required
        value="<?= e($category) ?>"><label>Description</label><textarea name="description"
        rows="4"><?= e($description) ?></textarea><label>Specifications</label><textarea name="specifications"
        rows="4"><?= e($specifications) ?></textarea><label>Price per day (₹) *</label><input type="number"
        name="price_per_day" min="1" step="0.01" required value="<?= e($price) ?>"><label>Availability</label><select
        name="availability">
        <option <?= $availability === 'Available' ? 'selected' : '' ?>>Available</option>
        <option <?= $availability === 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
    </select><label>Replace image (optional)</label><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    <p>Current image: <?= e($item['image'] ?: 'Default image') ?></p><button class="btn btn-primary">Update
        Equipment</button>
</form><?php admin_end(); ?>