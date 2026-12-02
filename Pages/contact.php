<?php
require_once '../db.php';
$pageTitle = 'Contact LensLease';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || $email === '' || $subject === '' || $message === '')
        $errors[] = 'Please complete all required fields.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';
    if (!$errors) {
        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages(full_name,email,phone,subject,message) VALUES(?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $phone, $subject, $message);
        if (mysqli_stmt_execute($stmt)) {
            flash('Your message has been sent. We will contact you soon.');
            header('Location: contact.php');
            exit;
        } else
            $errors[] = 'Unable to send your message right now.';
    }
}
include '../Includes/header.php'; ?>
<section class="page-hero contact-hero"><span class="eyebrow">WE’RE HERE TO HELP</span>
    <h1>Let’s talk about<br><span class="gold">your next shoot.</span></h1>
    <p>Have a question about equipment, dates or your booking? We’d love to hear from you.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="#contact-form">Send us a message</a><a
            class="btn btn-outline" href="equipment.php">Explore equipment</a></div>
    <div class="page-hero-image"><img
            src="https://i.pinimg.com/736x/b9/c3/e3/b9c3e3d8297f4b8447eb818e85d99990.jpg"
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1600&q=85'"
            alt="Photography workspace"></div>
</section>
<section class="section contact-details-section">
    <div class="section-heading">
        <div><span class="eyebrow">CONTACT DETAILS</span>
            <h2>Say <span class="gold">hello.</span></h2>
        </div>
        <p class="heading-side-copy">Reach out using the details below or send us a message through the form.</p>
    </div>
    <div class="contact-detail-cards">
        <div class="contact-detail-card"><span>⌖</span>
            <h3>Visit us</h3>
            <p>Kolkata, West Bengal, India</p>
        </div>
        <div class="contact-detail-card"><span>☎</span>
            <h3>Call us</h3>
            <p>+91 98765 43210</p>
        </div>
        <div class="contact-detail-card"><span>✉</span>
            <h3>Email us</h3>
            <p>info@lenslease.com</p>
        </div>
    </div>
</section>
<section class="section contact-form-section" id="contact-form">
    <div class="contact-form-intro"><span class="eyebrow">SEND A MESSAGE</span>
        <h2>Tell us what<br><span class="gold">you’re planning.</span></h2>
        <p>Share a few details and our team will get back to you.</p><img
            src="https://i.pinimg.com/1200x/3c/d6/51/3cd651180fd15d95c4287f8bd5be120c.jpg"
            alt="Camera on a desk">
    </div>
    <form class="form-card contact-form-card" method="post"><?php csrf_field(); ?>
        <h2>Write to us</h2><?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?><label>Full name *</label><input
            name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"><label>Email *</label><input
            type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"><label>Phone</label><input
            name="phone" value="<?= e($_POST['phone'] ?? '') ?>"><label>Subject *</label><input name="subject" required
            value="<?= e($_POST['subject'] ?? '') ?>"><label>Message *</label><textarea name="message" rows="5"
            required><?= e($_POST['message'] ?? '') ?></textarea><button class="btn btn-primary" type="submit">Send
            Message →</button>
    </form>
</section>
<section class="section map-section">
    <div class="section-heading">
        <div><span class="eyebrow">FIND OUR LOCATION</span>
            <h2>Based in <span class="gold">Kolkata.</span></h2>
        </div>
        <p class="heading-side-copy">Map location can be updated to your exact business address whenever you’re ready.
        </p>
    </div>
    <div class="map-frame"><iframe title="Map showing Kolkata, West Bengal"
            src="https://www.google.com/maps?q=Kolkata%2C%20West%20Bengal%2C%20India&output=embed" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
</section>
<?php include '../Includes/footer.php'; ?>