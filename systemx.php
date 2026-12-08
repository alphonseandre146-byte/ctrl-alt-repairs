<?php require_once __DIR__.'/includes/functions.php'; require_login(); $pageTitle="System X"; include __DIR__.'/includes/header.php'; ?>
<section class="section sx-wrap"><div class="container"><span class="eyebrow">NEON OVERDRIVE / EXPANSION 01</span><h1>SYSTEM <span class="sx-neon">X.</span></h1><p>Explore. Diagnose. Configure. Repair.</p><nav class="sx-tabs" aria-label="System X tools"></nav>
<div id="sx-tools" class="sx-panel"></div>
<section id="tracking" class="sx-panel"><h2>Live repair tracking</h2><p>Current status from your account. Updates automatically every 20 seconds.</p><div id="sx-tracking" aria-live="polite">Loading your repairs…</div><a href="dashboard.php">Manage requests</a></section>
</div></section><?php include __DIR__.'/includes/footer.php'; ?>