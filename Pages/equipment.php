<?php
require_once '../db.php';
$pageTitle = 'Equipment Collection | LensLease';
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$maxPrice = (float) ($_GET['max_price'] ?? 0);
$sql = "SELECT * FROM equipment WHERE 1=1";
$types = '';
$params = [];
if ($search !== '') {
    $sql .= " AND equipment_name LIKE ?";
    $types .= 's';
    $params[] = '%' . $search . '%';
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $types .= 's';
    $params[] = $category;
}
if ($maxPrice > 0) {
    $sql .= " AND price_per_day <= ?";
    $types .= 'd';
    $params[] = $maxPrice;
}
$sql .= " ORDER BY equipment_id DESC";
$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    $bindParams = [$stmt, $types];
    foreach ($params as $k => &$value) {
        $bindParams[] =& $value;
    }
    unset($value);
    call_user_func_array('mysqli_stmt_bind_param', $bindParams);
}
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
$cats = mysqli_query($conn, "SELECT DISTINCT category FROM equipment ORDER BY category");
include '../Includes/header.php'; ?>
<section class="page-hero equipment-hero"><span class="eyebrow">EXPLORE OUR COLLECTION</span>
    <h1>Find your next<br><span class="gold">creative tool.</span></h1>
    <p>Explore our collection and discover the right equipment for your next favourite frame.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="#equipment-list">Browse equipment</a><a
            class="btn btn-outline" href="contact.php">Need help choosing?</a></div>
    <div class="page-hero-image"><img
            src="https://i.pinimg.com/736x/8d/ba/74/8dba74a07049c53f469f9784fe1c5087.jpg"
            alt="Camera equipment collection"></div>
</section>
<section class="section collection-intro" id="equipment-list">
    <div><span class="eyebrow">PICK YOUR CREATIVE PARTNER</span>
        <h2>Explore the <span class="gold">collection.</span></h2>
    </div>
    <p>From camera bodies to lenses and accessories, browse gear for portraits, events, travel and everyday
        storytelling.</p>
</section>
<form class="filter-bar" method="get"><input type="search" name="search" placeholder="Search equipment..."
        value="<?= e($search) ?>"><select name="category">
        <option value="">All categories</option><?php if ($cats):
            while ($c = mysqli_fetch_assoc($cats)): ?>
                <option value="<?= e($c['category']) ?>" <?= $category === $c['category'] ? 'selected' : '' ?>><?= e($c['category']) ?>
                </option><?php endwhile; endif; ?>
    </select><input type="number" min="0" name="max_price" placeholder="Max ₹ / day"
        value="<?= $maxPrice > 0 ? e($maxPrice) : '' ?>"><button class="btn btn-primary" type="submit">Filter</button><a
        class="btn btn-outline" href="equipment.php">Reset</a></form>
<div class="equipment-grid section">
    <?php if ($items && mysqli_num_rows($items)):
        while ($item = mysqli_fetch_assoc($items)): ?>
            <article class="equipment-card"><a class="equipment-photo"
                    href="../User/equipment-details.php?id=<?= (int) $item['equipment_id'] ?>"><img
                        src="<?= e(equipment_image($item['image'])) ?>" alt="<?= e($item['equipment_name']) ?>"></a>
                <div class="equipment-info"><span class="card-category"><?= e($item['category']) ?> ·
                        <?= e($item['availability']) ?></span>
                    <h3><?= e($item['equipment_name']) ?></h3>
                    <p><?= e(mb_strimwidth($item['description'] ?? '', 0, 95, '…')) ?></p>
                    <div class="card-bottom"><span><strong>₹<?= number_format($item['price_per_day'], 2) ?></strong> /
                            day</span><a class="small-link"
                            href="../User/equipment-details.php?id=<?= (int) $item['equipment_id'] ?>">Details →</a></div>
                </div>
            </article><?php endwhile; else: ?>
        <div class="empty-state">
            <h3>No equipment found</h3>
            <p>Try changing your search or filters.</p>
        </div><?php endif; ?>
</div>
<section class="image-cta"
    style="background-image:linear-gradient(90deg,rgba(25,22,18,.78),rgba(25,22,18,.15)),url('https://i.pinimg.com/1200x/72/8d/bc/728dbcba8fedcff153e0e19883d46c81.jpg')">
    <div><span class="eyebrow">READY WHEN YOU ARE</span>
        <h2>Bring your idea<br>into focus.</h2><a class="btn btn-light" href="contact.php">Ask about a rental →</a>
    </div>
</section>
<?php include '../Includes/footer.php'; ?>