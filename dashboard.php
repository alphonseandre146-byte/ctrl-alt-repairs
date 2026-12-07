<?php
require_once __DIR__ . "/includes/functions.php";
require_login();
require __DIR__ . "/includes/catalog.php";
$allowedServices = array_keys($prices);
$selected = $_GET["service"] ?? $_POST["service"] ?? "";
if (!is_string($selected) || !isset($prices[$selected])) $selected = "";
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $action = $_POST["action"] ?? "";
    if ($action === "create") {
        $service = $_POST["service"] ?? "";
        $description = trim($_POST["description"] ?? "");
        if (!in_array($service, $allowedServices, true) || $description === "" || mb_strlen($description) > 2000) {
            $error = "Choose a service and enter a description (up to 2,000 characters).";
        } else {
            $method = $_POST["payment_method"] ?? "";
            if (!in_array($method, $paymentMethods, true)) { http_response_code(400); exit("Invalid payment preference."); }
            $device = $_POST["device"] ?? "";
            if (!in_array($device, ["Laptop", "Desktop", "Other"], true)) { http_response_code(400); exit("Invalid device."); }
            $description = "Device: " . $device . "\nPayment preference: " . $method . "\n\n" . $description;
            $stmt = $pdo->prepare("INSERT INTO service_requests (user_id, service, description) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION["user_id"], $service, $description]);
            $success = "Your service request has been submitted.";
        }
    } elseif ($action === "update") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $service = $_POST["service"] ?? "";
        $description = trim($_POST["description"] ?? "");
        if (!$id || !in_array($service, $allowedServices, true) || $description === "" || mb_strlen($description) > 2200) {
            $error = "Please check the updated service details.";
        } else {
            $stmt = $pdo->prepare("UPDATE service_requests SET service = ?, description = ? WHERE id = ? AND user_id = ? AND status = 'Pending'");
            $stmt->execute([$service, $description, $id, $_SESSION["user_id"]]);
            $success = $stmt->rowCount() ? "Your request has been updated." : "No editable request was changed.";
        }
    } elseif ($action === "delete") {
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare("DELETE FROM service_requests WHERE id = ? AND user_id = ? AND status = 'Pending'");
            $stmt->execute([$id, $_SESSION["user_id"]]);
            $success = $stmt->rowCount() ? "Your request has been deleted." : "No editable request was deleted.";
        }
    }
}
$stmt = $pdo->prepare("SELECT id, service, description, status, created_at FROM service_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
$requests = $stmt->fetchAll();
$pageTitle = "Dashboard";
include __DIR__ . "/includes/header.php";
?>
<section class="page-banner"><div class="container"><span class="eyebrow">YOUR CTRL+ALT ACCOUNT</span><h1>Mission <em>control.</em></h1><p>View and manage your computer service requests.</p></div></section>
<section class="section"><div class="container dashboard-layout">
  <div class="portal-label"><span class="eyebrow">CUSTOMER CONTROL CENTER</span><a class="text-link" href="services.php">Browse services ↗</a></div><div class="dashboard-welcome"><div><span class="eyebrow">YOUR ACCOUNT</span><h2><span id="welcomeMessage">Welcome</span>, <?php echo e($_SESSION["user_name"]); ?>.</h2><p>Need assistance? Choose a service to start a repair request.</p></div><div class="dashboard-mark" aria-hidden="true">CR</div></div>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?php echo e($error); ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success" role="status"><?php echo e($success); ?></div><?php endif; ?>
  <div class="rv-steps rv-portal"><article><h3>Live tracking</h3><a href="systemx.php#tracking">View repair status ↗</a></article><article><h3>Appointment requests</h3><a href="systemx.php#booking">Choose a slot ↗</a></article><article><h3>Repair tools</h3><a href="systemx.php">Launch SYSTEM X ↗</a></article></div><div class="dashboard-columns">
    <div class="form-card" id="request-form"><h2>Repair checkout</h2><?php if (!$selected): ?><p>Choose a repair to see its price and payment options.</p><a class="btn" href="services.php">Browse services ↗</a><?php else: ?><h3><?= e($selected) ?></h3><p class="repair-price">EC$<?= number_format($prices[$selected], 2) ?></p><p>Starting estimate; final cost confirmed after inspection.</p><form method="POST" action="dashboard.php" id="serviceRequestForm" data-formspree="https://formspree.io/f/mqpqdaob">
      <input type="hidden" name="_subject" value="New Ctrl+Alt+Repairs service request"><input type="hidden" name="Customer name" value="<?php echo e($_SESSION["user_name"]); ?>"><input type="hidden" name="Customer email" value="<?php echo e($_SESSION["user_email"] ?? ""); ?>"><input type="hidden" name="_format" value="plain"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="action" value="create">
      <input type="hidden" name="service" value="<?= e($selected) ?>"><input type="hidden" name="estimate" value="<?= e($prices[$selected]) ?>">
      <div class="form-group"><label for="device">Device type</label><select id="device" name="device"><option>Laptop</option><option>Desktop</option><option>Other</option></select></div>
      <div class="form-group"><label for="description">Describe the problem</label><textarea id="description" name="description" rows="5" maxlength="2000" required></textarea></div>
      <div class="form-group"><label for="payment_method">Payment preference</label><select id="payment_method" name="payment_method"><?php foreach ($paymentMethods as $method): ?><option><?= e($method) ?></option><?php endforeach; ?></select></div><div class="checkout-total"><span>Estimated total</span><strong class="repair-price">EC$<?= number_format($prices[$selected], 2) ?></strong></div><p>No real payment is collected.</p><p class="form-note">Your request is saved to your account and emailed to the Ctrl+Alt+Repairs inbox.</p><div class="form-status" id="formspreeStatus" aria-live="polite"></div><button class="btn btn-full" type="submit">Confirm service request</button>
    </form><?php endif; ?></div>
    <div class="requests-panel"><div class="panel-heading"><div><span class="eyebrow">REQUEST HISTORY</span><h2>My Requests</h2></div><span class="count-pill"><?php echo count($requests); ?> total</span></div>
    <?php if (!$requests): ?><div class="empty-state"><div class="empty-icon">📋</div><h3>No requests yet</h3><p>Your service requests will appear here after you submit one.</p></div>
    <?php else: foreach ($requests as $request): ?>
      <article class="request-card">
        <div class="request-top"><h3><?php echo e($request["service"]); ?></h3><span class="status"><?php echo e($request["status"] === "Pending" ? "Request received" : $request["status"]); ?></span></div>
        <p class="repair-price">EC$<?= number_format($prices[$request["service"]] ?? 0, 2) ?> estimate</p><p><?php echo nl2br(e($request["description"])); ?></p><small>Submitted: <?php echo e($request["created_at"]); ?></small>
        <?php if ($request["status"] === "Pending"): ?>
        <details class="edit-details"><summary>Edit this request</summary><form method="POST" action="dashboard.php" class="edit-form">
          <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?php echo (int)$request["id"]; ?>">
          <div class="form-group"><label>Service</label><select name="service" required><?php foreach ($allowedServices as $service): ?><option value="<?php echo e($service); ?>" <?php echo $service === $request["service"] ? "selected" : ""; ?>><?php echo e($service); ?></option><?php endforeach; ?></select></div>
          <div class="form-group"><label>Description</label><textarea name="description" rows="3" maxlength="2200" required><?php echo e($request["description"]); ?></textarea></div><button class="btn btn-small" type="submit">Save Changes</button>
        </form></details>
        <form method="POST" action="dashboard.php" class="delete-form"><input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo (int)$request["id"]; ?>"><button class="btn btn-danger btn-small" type="submit">Delete Request</button></form>
        <?php endif; ?>
      </article>
    <?php endforeach; endif; ?>
    </div>
  </div>
</div></section>
<?php include __DIR__ . "/includes/footer.php"; ?>