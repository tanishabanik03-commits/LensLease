<?php require_once 'admin-common.php';
$errors = [];
$name = $category = $description = $specifications = '';
$price = '';
$availability = 'Available';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $name = trim($_POST['equipment_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specifications = trim($_POST['specifications'] ?? '');
    $price = (float) ($_POST['price_per_day'] ?? 0);
    $availability = $_POST['availability'] ?? 'Available';
    if ($name === '' || $category === '' || $price <= 0)
        $errors[] = 'Name, category and a positive price are required.';
    if (!in_array($availability, ['Available', 'Unavailable'], true))
        $availability = 'Available';
    if (!$errors) {
        try {
            $image = save_equipment_image();
            $stmt = mysqli_prepare($conn, 'INSERT INTO equipment(equipment_name,category,description,price_per_day,availability,specifications,image) VALUES(?,?,?,?,?,?,?)');
            mysqli_stmt_bind_param($stmt, 'sssdsss', $name, $category, $description, $price, $availability, $specifications, $image);
            if (mysqli_stmt_execute($stmt)) {
                flash('Equipment added successfully.');
                header('Location: equipment.php');
                exit;
            } else
                $errors[] = 'Could not save equipment.';
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}
admin_start('Add Equipment'); ?>
<div class="admin-page-heading">
    <div><span class="eyebrow">INVENTORY</span>
        <h1>Add equipment</h1>
    </div><a class="btn btn-outline" href="equipment.php">← Back</a>
</div><?php foreach ($errors as $error): ?>
    <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
<form class="form-card admin-form" method="post" enctype="multipart/form-data"><?php csrf_field(); ?><label>Equipment name *</label><input
        name="equipment_name" required value="<?= e($name) ?>"><label>Category *</label><input name="category" required
        placeholder="Camera, Lens, Lighting..." value="<?= e($category) ?>"><label>Description</label><textarea
        name="description" rows="4"><?= e($description) ?></textarea><label>Specifications</label><textarea
        name="specifications" rows="4"><?= e($specifications) ?></textarea><label>Price per day (₹) *</label><input
        type="number" name="price_per_day" min="1" step="0.01" required
        value="<?= e($price) ?>"><label>Availability</label><select name="availability">
        <option <?= $availability === 'Available' ? 'selected' : '' ?>>Available</option>
        <option <?= $availability === 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
    </select><label>Equipment image (JPG/PNG/WEBP, max 4 MB)</label><input type="file" name="image"
        accept=".jpg,.jpeg,.png,.webp"><button class="btn btn-primary">Save Equipment</button></form>
<?php admin_end(); ?>