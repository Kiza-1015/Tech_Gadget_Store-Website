<?php
$page_title = 'Register - TechZone';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'Email already registered. <a href="login.php">Login instead</a>';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
            $stmt->bind_param('sss', $name, $email, $hash);
            $stmt->execute();
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
require_once 'includes/header.php';
?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Create Account</h2>
        <p>Join TechZone today for exclusive deals</p>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <form method="POST" id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" value="<?= sanitize($_POST['name'] ?? '') ?>">
                <small data-error="name" style="color:#ef4444"></small>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>">
                <small data-error="email" style="color:#ef4444"></small>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 6 characters">
                    <small data-error="password" style="color:#ef4444"></small>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Repeat password">
                    <small data-error="confirm_password" style="color:#ef4444"></small>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        <div style="text-align:center;margin-top:20px;color:#64748b;font-size:.9rem;">
            Already have an account? <a href="login.php" style="color:#2563eb;font-weight:600;">Login</a>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
