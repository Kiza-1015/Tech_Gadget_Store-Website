<?php
$page_title = 'Contact Us - TechZone';
require_once 'includes/header.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Name, email, and message are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $subject, $message);
        $stmt->execute();
        $success = 'Message sent! We\'ll get back to you within 24 hours.';
    }
}
?>

<div class="page-hero">
    <div class="container"><h1><i class="fas fa-envelope"></i> Contact Us</h1><p>We'd love to hear from you</p></div>
</div>

<section class="contact-section">
    <div class="container">
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <div class="contact-grid">
            <div class="contact-info-card">
                <h3>Get In Touch</h3>
                <p>Have a question about a product or need support? We're here to help!</p>
                <div class="contact-detail">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-map-marker-alt" style="color:#f59e0b;"></i>
                    </div>
                    <div>
                        <h4>Address</h4>
                        <p>123 Tech Street, Colombo 03, Sri Lanka</p>
                    </div>
                </div>
                <div class="contact-detail">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-phone" style="color:#f59e0b;"></i>
                    </div>
                    <div>
                        <h4>Phone</h4>
                        <p>+94 11 234 5678</p>
                        <p style="color:#64748b;font-size:.8rem;">Mon-Fri, 9am - 6pm</p>
                    </div>
                </div>
                <div class="contact-detail">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-envelope" style="color:#f59e0b;"></i>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p>support@techzone.lk</p>
                    </div>
                </div>
                <div style="margin-top:28px;">
                    <h4 style="margin-bottom:12px;color:#fff;">Business Hours</h4>
                    <div style="display:flex;justify-content:space-between;color:#94a3b8;font-size:.9rem;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.1);">
                        <span>Mon - Fri</span><span>9:00am - 6:00pm</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;color:#94a3b8;font-size:.9rem;padding:6px 0;border-bottom:1px solid rgba(255,255,255,.1);">
                        <span>Saturday</span><span>10:00am - 4:00pm</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;color:#94a3b8;font-size:.9rem;padding:6px 0;">
                        <span>Sunday</span><span style="color:#ef4444;">Closed</span>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:20px;">Send Us a Message</h3>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" name="name" placeholder="John Doe" value="<?= sanitize($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="How can we help?" value="<?= sanitize($_POST['subject'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5" placeholder="Write your message here..."><?= sanitize($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
