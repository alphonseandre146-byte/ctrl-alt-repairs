<?php
require_once __DIR__ . "/includes/functions.php";
require_login();
$error = "";
$success = "";
$subject = "";
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");
    if ($subject === "" || mb_strlen($subject) > 150 || $message === "" || mb_strlen($message) > 5000) {
        $error = "Please enter a subject (up to 150 characters) and a message (up to 5,000 characters).";
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION["user_id"], $subject, $message]);
        $success = "Your message has been saved. Thank you for contacting Ctrl+Alt+Repairs.";
        $subject = "";
        $message = "";
    }
}
$pageTitle = "Contact Us";
include __DIR__ . "/includes/header.php";
?>
<section class="page-banner"><div class="container"><span class="eyebrow">WE'RE HERE TO HELP</span><h1>Open a <em>connection.</em></h1><p>Send us a message and tell us how we can assist.</p></div></section>
<section class="section"><div class="container contact-layout">
  <div class="contact-info"><span class="eyebrow">01 / SUPPORT CHANNEL</span><h2>Get in touch</h2><p>Use the form to send a message to the Ctrl+Alt+Repairs team. Your message will be saved to the website database.</p><div class="contact-detail"><strong>Email</strong><span>support@techfix.example</span></div><div class="contact-detail"><strong>Location</strong><span>Grenada</span></div><p class="small-note">The contact details shown are demonstration details for this fictional business.</p></div>
  <div class="form-card"><span class="eyebrow">02 / MESSAGE CONSOLE</span><h2>Send a Message</h2>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?php echo e($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success" role="status"><?php echo e($success); ?></div><?php endif; ?>
    <form method="POST" action="contact.php">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
      <div class="form-group"><label for="subject">Subject</label><input id="subject" name="subject" type="text" maxlength="150" value="<?php echo e($subject); ?>" required></div>
      <div class="form-group"><label for="message">Message</label><textarea id="message" name="message" rows="6" maxlength="5000" required><?php echo e($message); ?></textarea></div>
      <p class="rv-count" id="messageCount" aria-live="off">0 / 5000 characters</p><button class="btn" type="submit">Send Message ↗</button>
    </form>
  </div>
</div></section>
<section class="section"><div class="container rv-steps"><article><h3>Need a repair?</h3><a href="dashboard.php">Submit a request ↗</a></article><article><h3>Track your device</h3><a href="systemx.php#tracking">Open tracking ↗</a></article><article><h3>Prefer an appointment?</h3><a href="systemx.php#booking">Request a slot ↗</a></article></div></section><script>const msg=document.getElementById("message"), count=document.getElementById("messageCount");function updateCount(){count.textContent=msg.value.length+" / 5000 characters";}msg.addEventListener("input",updateCount);updateCount();</script><?php include __DIR__ . "/includes/footer.php"; ?>