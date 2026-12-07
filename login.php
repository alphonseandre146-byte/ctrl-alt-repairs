<?php
require_once __DIR__ . "/includes/functions.php";
if (is_logged_in()) { header("Location: dashboard.php"); exit; }
$error = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "The email address or password was not correct.";
}
$pageTitle = "Login";
include __DIR__ . "/includes/header.php";
?>
<section class="auth-section"><div class="form-card auth-card"><div class="auth-heading"><span class="eyebrow">WELCOME BACK</span><h1>Access your <em>system.</em></h1><p>Log in to manage your service requests.</p></div>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?php echo e($error); ?></div><?php endif; ?>
<form method="POST" action="login.php">
<input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<div class="form-group"><label for="email">Email Address</label><input id="email" type="email" name="email" maxlength="150" value="<?php echo e($email); ?>" autocomplete="email" required></div>
<div class="form-group"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
<button class="btn btn-full" type="submit">Login</button>
</form><p class="form-footnote">Don't have an account? <a href="register.php">Create one here</a>.</p>
</div></section>
<?php include __DIR__ . "/includes/footer.php"; ?>