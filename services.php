<?php
require_once __DIR__ . "/includes/functions.php";
require_login();
$pageTitle = "Services";
include __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/catalog.php";
?>
<section class="page-banner"><div class="container"><span class="eyebrow">HOW WE CAN HELP</span><h1>Find your <em>fix.</em></h1><p>Explore the support available from Ctrl+Alt+Repairs.</p></div></section>
<section class="section"><div class="container"><div class="rv-service-tools"><label for="serviceFilter">Find a service</label><input id="serviceFilter" type="search" placeholder="Search repairs, upgrades, Wi-Fi…"><a class="text-link" href="systemx.php">Open repair estimator ↗</a></div><p id="serviceCount" aria-live="polite"></p><div class="card-grid service-grid">
<?php foreach ($services as $service): ?>
<a class="service-card clickable-service" href="dashboard.php?service=<?= rawurlencode($service[1]) ?>#request-form"><span class="service-arrow" aria-hidden="true">↗</span><div class="service-icon" aria-hidden="true"><?php echo e($service[0]); ?></div><h2><?php echo e($service[1]); ?></h2><p><?php echo e($service[2]); ?></p><span class="eyebrow">STARTING AT</span><strong class="repair-price">EC$<?= number_format($service[3], 2) ?></strong></a>
<?php endforeach; ?>
</div></div></section>
<script>const filter=document.getElementById("serviceFilter"),cards=[...document.querySelectorAll(".service-grid .service-card")];function filterServices(){let n=0;cards.forEach(c=>{c.hidden=!c.textContent.toLowerCase().includes(filter.value.trim().toLowerCase());if(!c.hidden)n++;});document.getElementById("serviceCount").textContent=n+" services available";}filter.addEventListener("input",filterServices);filterServices();</script><?php include __DIR__ . "/includes/footer.php"; ?>