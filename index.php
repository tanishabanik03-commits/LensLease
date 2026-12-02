<?php
require_once 'db.php';
$pageTitle = 'LensLease | Camera & Photography Gear Rentals';
$featured = mysqli_query($conn, "SELECT * FROM equipment ORDER BY equipment_id DESC LIMIT 6");
include 'Includes/header.php';
?>
<section class="home-hero editorial-hero">
  <div class="hero-copy"><span class="eyebrow">MAKE ROOM FOR YOUR CREATIVITY</span>
    <h1>Every great story<br>deserves the <span class="gold">right lens.</span></h1>
    <p>Rent cameras, lenses and photography essentials for the moments you want to keep forever.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="Pages/equipment.php">Explore Equipment</a><a
        class="btn btn-outline" href="Pages/about.php">Our Story</a></div>
    <!-- <div class="hero-note">✦ Carefully selected gear &nbsp; ✦ Easy rentals &nbsp; ✦ Creative freedom</div> -->
  </div>
  <div class="hero-image"><img
      src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=85"
      onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=85'"
      alt="Camera and photography equipment">
    <div class="image-badge"><strong>Find your focus</strong><span>Rent · Create · Repeat</span></div>
  </div>
</section>
<section class="section intro-strip">
  <div><span class="eyebrow">A LITTLE ABOUT LENSLEASE</span>
    <h2>Big ideas, without the<br><span class="gold">big equipment bill.</span></h2>
  </div>
  <div class="intro-copy">
    <p>Whether you're learning photography, planning a special shoot or working on a professional project, LensLease
      helps you get the gear you need—only for the time you need it.</p><a class="text-link" href="Pages/about.php">Get
      to know us →</a>
  </div>
</section>
<section class="section collection-section">
  <div class="section-heading">
    <div><span class="eyebrow">THE COLLECTION</span>
      <h2>Gear for every <span class="gold">story.</span></h2>
      <p>Thoughtfully selected tools for your next creative chapter.</p>
    </div><a class="text-link" href="Pages/equipment.php">View all equipment →</a>
  </div>
  <div class="equipment-grid">
    <?php if ($featured && mysqli_num_rows($featured)):
      while ($item = mysqli_fetch_assoc($featured)): ?>
        <article class="equipment-card"><a class="equipment-photo"
            href="User/equipment-details.php?id=<?= (int) $item['equipment_id'] ?>"><img
              src="<?= e(equipment_image($item['image'])) ?>" alt="<?= e($item['equipment_name']) ?>"></a>
          <div class="equipment-info"><span class="card-category"><?= e($item['category']) ?></span>
            <h3><?= e($item['equipment_name']) ?></h3>
            <div class="card-bottom"><span><strong>₹<?= number_format($item['price_per_day'], 2) ?></strong> / day</span><a
                class="small-link" href="User/equipment-details.php?id=<?= (int) $item['equipment_id'] ?>">View details →</a>
            </div>
          </div>
        </article><?php endwhile; else: ?>
      <div class="empty-state">
        <h3>Our collection is growing</h3>
        <p>Equipment added by our team will appear here.</p><a href="Pages/equipment.php" class="text-link">Explore
          collection →</a>
      </div><?php endif; ?>
  </div>
</section>
<section class="section category-section">
  <div class="section-heading">
    <div><span class="eyebrow">CHOOSE YOUR KIT</span>
      <h2>Start with what<br><span class="gold">you want to create.</span></h2>
    </div>
  </div>
  <div class="category-cards"><a class="category-card" href="Pages/equipment.php"><img
        src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=700&q=80"
        alt="Camera"><span>Camera bodies <b>↗</b></span></a><a class="category-card" href="Pages/equipment.php"><img
        src="https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=700&q=80"
        alt="Camera lens"><span>Lenses & optics <b>↗</b></span></a><a class="category-card"
      href="Pages/equipment.php"><img
        src="https://images.unsplash.com/photo-1581591524425-c7e0978865fc?auto=format&fit=crop&w=700&q=80"
        alt="Photography accessories"><span>Studio essentials <b>↗</b></span></a></div>
</section>
<section class="section benefits">
  <div class="section-heading">
    <div><span class="eyebrow">WHY LENSLEASE</span>
      <h2>More freedom.<br><span class="gold">Better stories.</span></h2>
    </div>
    <p class="heading-side-copy">Spend less time worrying about gear and more time bringing your ideas to life.</p>
  </div>
  <div class="benefit-grid">
    <div class="benefit"><span>01</span>
      <h3>Quality checked</h3>
      <p>Equipment is carefully selected so you can focus on your work.</p>
    </div>
    <div class="benefit"><span>02</span>
      <h3>Flexible rentals</h3>
      <p>Choose a rental period that works for your project and schedule.</p>
    </div>
    <div class="benefit"><span>03</span>
      <h3>Simple booking</h3>
      <p>Browse, reserve and manage your rentals in one convenient place.</p>
    </div>
  </div>
</section>
<section class="image-cta"
  style="background-image:linear-gradient(90deg,rgba(25,22,18,.78),rgba(25,22,18,.15)),url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1800&q=85')">
  <div><span class="eyebrow">YOUR NEXT CHAPTER STARTS HERE</span>
    <h2>Have a vision?<br>Let’s find your gear.</h2><a class="btn btn-light" href="Pages/equipment.php">Browse the
      collection →</a>
  </div>
</section>
<?php include 'Includes/footer.php'; ?>