<?php
require __DIR__ . '/../core/bootstrap.php';
$uid = require_login('patient');
$specs = db_all('SELECT DISTINCT d.specilization AS s FROM doctors d WHERE d.specilization IS NOT NULL AND d.specilization <> "" ORDER BY d.specilization');
$slots = time_slots();
if (is_post()) {
    $spec = post('specialization'); $doc = (int)post('doctor'); $date = post('appdate'); $time = post('apptime');
    $d = $doc ? db_row('SELECT * FROM doctors WHERE id = ? AND specilization = ?', [$doc, $spec]) : null;
    $ts = strtotime("$date $time");
    if (!$d) flash('err', 'Choose a specialization and a doctor.');
    elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !in_array($time, $slots, true)) flash('err', 'Choose a valid date and time slot.');
    elseif (!$ts || $ts <= time()) flash('err', 'Pick a date and time in the future.');
    elseif (db_val('SELECT COUNT(*) FROM appointment WHERE doctorId=? AND appointmentDate=? AND appointmentTime=? AND userStatus=1 AND doctorStatus=1', [$doc, $date, $time])) flash('err', 'That slot is already taken. Please choose another time.');
    elseif (db_val('SELECT COUNT(*) FROM appointment WHERE userId=? AND appointmentDate=? AND appointmentTime=? AND userStatus=1 AND doctorStatus=1', [$uid, $date, $time])) flash('err', 'You already have an appointment at that time.');
    else {
        db_exec('INSERT INTO appointment (doctorSpecialization,doctorId,userId,consultancyFees,appointmentDate,appointmentTime,userStatus,doctorStatus) VALUES (?,?,?,?,?,?,1,1)',
            [$spec, $doc, $uid, (int)$d['docFees'], $date, $time]);
        flash('ok', 'Appointment booked with Dr. ' . $d['doctorName'] . ' on ' . fmt_date($date) . ' at ' . $time . '.');
        redirect('hrms/appointment-history.php');
    }
    redirect('hrms/book-appointment.php');
}
page_start(['role' => 'patient', 'title' => 'Book appointment', 'nav' => 'book', 'sub' => 'Choose a specialization, a doctor and a time.']);
?>
<div class="grid g-main">
<section class="card">
  <?php if (!$specs): echo empty_state('No doctors available', 'The hospital has not added any doctors yet.', '', 'stethoscope'); else: ?>
  <form method="post" class="form cols" id="book">
    <?= csrf_field() ?>
    <div class="field"><label for="spec">Specialization</label>
      <select id="spec" name="specialization" required><option value="">Select specialization</option>
        <?php foreach ($specs as $s): ?><option><?= e($s['s']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="doc">Doctor</label>
      <select id="doc" name="doctor" required disabled><option value="">Select a specialization first</option></select></div>
    <div class="field"><label for="date">Date</label>
      <input id="date" name="appdate" type="date" required min="<?= date('Y-m-d') ?>"></div>
    <div class="field"><label for="time">Time</label>
      <select id="time" name="apptime" required><option value="">Select time</option>
        <?php foreach ($slots as $t): ?><option><?= e($t) ?></option><?php endforeach; ?></select>
      <span class="hint" id="slot-hint">Greyed-out times are already booked.</span></div>
    <div class="full"><button class="btn lg" type="submit"><?= icon('check', 17) ?>Confirm appointment</button></div>
  </form>
  <?php endif; ?>
</section>
<aside class="card" id="summary" aria-live="polite">
  <div class="card-head"><h2>Summary</h2></div>
  <dl class="dl" style="grid-template-columns:110px 1fr">
    <dt>Doctor</dt><dd id="s-doc" class="muted">Not chosen</dd>
    <dt>Fee</dt><dd id="s-fee" class="muted">—</dd>
    <dt>When</dt><dd id="s-when" class="muted">Not chosen</dd>
  </dl>
  <p class="muted small" style="margin-top:16px">You pay the consultation fee at the hospital. You can cancel from My appointments.</p>
</aside>
</div>
<script>
(function(){
  var spec=document.getElementById('spec'),doc=document.getElementById('doc'),date=document.getElementById('date'),time=document.getElementById('time');
  if(!spec)return;
  var url='<?= e(url('hrms/get_doctor.php')) ?>', fees={};
  function sum(){
    var o=doc.options[doc.selectedIndex];
    var has=doc.value!=='';
    document.getElementById('s-doc').textContent=has?'Dr. '+o.text:'Not chosen';
    document.getElementById('s-fee').textContent=has&&fees[doc.value]!=null?'₹'+Number(fees[doc.value]).toLocaleString('en-IN'):'—';
    document.getElementById('s-when').textContent=(date.value&&time.value)?date.value+' at '+time.value:'Not chosen';
    ['s-doc','s-fee','s-when'].forEach(function(i){var el=document.getElementById(i);el.className=el.textContent.match(/Not chosen|—/)?'muted':'';});
  }
  function slots(){
    Array.prototype.forEach.call(time.options,function(o){o.disabled=false;});
    if(!doc.value||!date.value){sum();return;}
    HRMS.post(url,{booked:doc.value,date:date.value}).then(function(t){
      var taken=JSON.parse(t);
      Array.prototype.forEach.call(time.options,function(o){ if(o.value&&taken.indexOf(o.value)>-1){o.disabled=true;if(o.selected)time.value='';} });
      sum();
    });
  }
  spec.addEventListener('change',function(){
    doc.innerHTML='<option value="">Loading…</option>';doc.disabled=true;
    if(!spec.value){doc.innerHTML='<option value="">Select a specialization first</option>';sum();return;}
    HRMS.post(url,{specialization:spec.value}).then(function(t){
      var l=JSON.parse(t);fees={};
      doc.innerHTML='<option value="">Select doctor</option>';
      l.forEach(function(d){fees[d.id]=d.fees;var o=document.createElement('option');o.value=d.id;o.textContent=d.name;doc.appendChild(o);});
      doc.disabled=false;sum();
    });
  });
  doc.addEventListener('change',slots);date.addEventListener('change',slots);time.addEventListener('change',sum);
})();
</script>
<?php page_end();
