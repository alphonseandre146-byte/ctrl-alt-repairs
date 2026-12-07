<?php
require_once __DIR__ . "/includes/functions.php";
require_login();
$pageTitle = "Settings";
include __DIR__ . "/includes/header.php";
?>
<section class="page-banner"><div class="container"><span class="eyebrow">MAKE IT YOURS</span><h1>Make it <em>yours.</em></h1><p>Fine-tune the Ctrl+Alt+Repairs experience.</p></div></section>
<section class="section"><div class="container settings-layout">
  <div class="settings-intro"><span class="eyebrow">YOUR SPACE</span><h2>A look that works for you.</h2><p>Choose a display mode and font style. Your preferences are saved in this browser.</p><div class="settings-clock"><span class="eyebrow">LIVE LOCAL TIME</span><strong id="settingsClock">--:--:--</strong><span id="settingsDate">Loading date...</span></div></div>
  <div class="form-card settings-card"><div class="setting-row"><div><h3>Appearance</h3><p>Switch between the neon night look and a bright workspace.</p></div><div class="setting-actions"><button class="choice-button" type="button" data-theme-choice="dark">☾ Dark</button><button class="choice-button" type="button" data-theme-choice="light">☀ Light</button></div></div>
  <div class="setting-row"><div><h3>Typography</h3><p>Choose a clean sans-serif or an editorial serif style.</p></div><div class="setting-actions"><button class="choice-button" type="button" data-font-choice="sans">Aa Sans</button><button class="choice-button" type="button" data-font-choice="serif">Aa Serif</button></div></div>
  <div class="setting-row"><div><h3>Motion effects</h3><p>Turn off the moving brand text and glow animations.</p></div><label class="switch-label"><input type="checkbox" id="motionToggle"><span>Reduce motion</span></label></div>
  <div class="setting-row"><div><h3>Welcome experience</h3><p>Replay the welcome message anytime.</p></div><button type="button" class="choice-button" data-welcome-replay>Replay welcome</button></div><div class="setting-row"><div><h3>SYSTEM X effects</h3><p>Sound, circuit background and cursor trail.</p></div><a class="text-link" href="systemx.php#sx-preferences">Customize ↗</a></div><p class="form-note">Settings are stored locally in this browser and do not change your account password or personal data.</p></div>
</div></section>
<?php include __DIR__ . "/includes/footer.php"; ?>
