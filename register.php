<?php
require_once __DIR__ . "/includes/functions.php";
if (is_logged_in()) { header("Location: dashboard.php"); exit; }
$error = "";
$name = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    if ($name === "" || mb_strlen($name) > 100 || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email address.";
    } elseif (strlen($password) < 8) {
        $error = "Your password must be at least 8 characters long.";
    } elseif ($password !== $confirm) {
        $error = "The passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "An account with that email address already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert->execute([$name, $email, $hash]);
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;
            header("Location: dashboard.php");
            exit;
        }
    }
}
$pageTitle = "Register";
include __DIR__ . "/includes/header.php";
?>
<section class="auth-section"><div class="form-card auth-card"><div class="auth-heading"><span class="eyebrow">GET STARTED</span><h1>Begin your <em>reboot.</em></h1><p>Register to submit and manage your service requests.</p></div>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?php echo e($error); ?></div><?php endif; ?>
<form method="POST" action="register.php">
<input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
<div class="form-group"><label for="name">Full Name</label><input id="name" type="text" name="name" maxlength="100" value="<?php echo e($name); ?>" autocomplete="name" required></div>
<div class="form-group"><label for="email">Email Address</label><input id="email" type="email" name="email" maxlength="150" value="<?php echo e($email); ?>" autocomplete="email" required></div>
<div class="form-group"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required><small>Use at least 8 characters.</small></div>
<div class="form-group"><label for="confirm_password">Confirm Password</label><input id="confirm_password" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></div>
<button class="btn btn-full" type="submit">Create Account</button>
</form><p class="form-footnote">Already registered? <a href="login.php">Login here</a>.</p>
</div></section>
<?php include __DIR__ . "/includes/footer.php"; ?>