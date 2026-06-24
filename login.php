<?php
$page_title = 'Login - TechZone';
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];
            $redirect = $_GET['redirect'] ?? ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php');
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
require_once 'includes/header.php';
?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Welcome Back!</h2>
        <p>Sign in to your TechZone account</p>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <?php if (!empty($_GET['registered'])): ?>
        <div class="alert alert-success">Account created! You can now log in.</div>
        <?php endif; ?>
        <form method="POST" id="loginForm">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>">
                <small data-error="email" style="color:#ef4444"></small>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password">
                <small data-error="password" style="color:#ef4444"></small>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        <div style="text-align:center;margin-top:20px;color:#64748b;font-size:.9rem;">
            Don't have an account? <a href="register.php" style="color:#2563eb;font-weight:600;">Register</a>
        </div>
        <div style="text-align:center;margin-top:12px;padding:12px;background:#f8fafc;border-radius:8px;font-size:.8rem;color:#64748b;">
            <strong>Demo:</strong> admin@techstore.com / password
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
