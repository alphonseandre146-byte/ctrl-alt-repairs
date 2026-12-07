<?php
require_once __DIR__.'/includes/functions.php'; require_login();
$pageTitle='System X'; $notice=''; $appointments=[]; $available=true;
$services=['Computer Repairs','Hardware Upgrades','Virus Removal','Computer Maintenance']; $times=['09:00','10:30','13:00','15:00'];
try {
if ($_SERVER['REQUEST_METHOD']==='POST') { verify_csrf(); $date=$_POST['day']??''; $time=$_POST['time']??''; $service=$_POST['service']??''; $d=is_string($date)?DateTimeImmutable::createFromFormat('!Y-m-d',$date):false;
if (!$d || $d->format('Y-m-d')!==$date || $date<date('Y-m-d') || !in_array($time,$times,true) || !in_array($service,$services,true)) {$notice='Choose a valid future appointment date and service.';} else { $s=$pdo->prepare('INSERT INTO systemx_appointments (user_id,appointment_date,appointment_time,service) VALUES (?,?,?,?)'); $s->execute([$_SESSION['user_id'],$date,$time,$service]); $_SESSION['sx_notice']='Appointment requested. Await confirmation.'; header('Location: systemx.php#booking'); exit; }}
$s=$pdo->prepare('SELECT appointment_date,appointment_time,service,status FROM systemx_appointments WHERE user_id=? ORDER BY appointment_date'); $s->execute([$_SESSION['user_id']]); $appointments=$s->fetchAll();
} catch(PDOException $ex) {error_log($ex->getMessage()); $available=false; $notice='Appointment storage unavailable. Import database/systemx.sql or check the database.';}
if(isset($_SESSION['sx_notice'])) {$notice=$_SESSION['sx_notice']; unset($_SESSION['sx_notice']);}
include __DIR__.'/includes/header.php'; ?>
<section class="section sx-wrap"><div class="container"><span class="eyebrow">NEON OVERDRIVE / EXPANSION 01</span><h1>SYSTEM <span class="sx-neon">X.</span></h1><p>Explore. Diagnose. Configure. Repair.</p><nav class="sx-tabs" aria-label="System X tools"></nav>
<div id="sx-tools" class="sx-panel"></div>
<section id="tracking" class="sx-panel"><h2>Live repair tracking</h2><p>Current status from your account. Updates automatically every 20 seconds.</p><div id="sx-tracking" aria-live="polite">Loading your repairs…</div><a href="dashboard.php">Manage requests ↗</a></section>
<section id="booking" class="sx-panel"><h2>Appointment requests</h2><p>Choose a preferred slot. Requests are not confirmed bookings.</p><?php if($notice): ?><p role="status"><?=e($notice)?></p><?php endif; ?>
<?php if($available): ?><form method="post" action="systemx.php#booking"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Preferred date<input type="date" name="day" min="<?=date('Y-m-d')?>" required></label><label>Time<select name="time"><?php foreach($times as $t): ?><option><?=e($t)?></option><?php endforeach;?></select></label><label>Service<select name="service"><?php foreach($services as $s): ?><option><?=e($s)?></option><?php endforeach;?></select></label><button class="btn">Request appointment</button></form><?php foreach($appointments as $a): ?><p><?=e($a['appointment_date'].' '.$a['appointment_time'].' · '.$a['service'].' · '.$a['status'])?></p><?php endforeach; endif; ?></section>
<section class="sx-panel"><h2>Interface settings</h2><div id="sx-preferences"></div></section></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
