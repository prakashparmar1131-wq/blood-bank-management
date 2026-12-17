<?php require 'pub.php'; phead('Request Blood');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=(int)post('units');
  if($u<1) msg('Units must be at least 1.',false);
  elseif(!preg_match('/^[0-9]{10}$/',post('mobile'))) msg('Enter a valid 10 digit mobile number.',false);
  elseif(run("INSERT INTO blood_requests(patient_name,blood_group,units,hospital,contact_name,mobile,email,reason,user_id) VALUES(?,?,?,?,?,?,?,?,?)",
      'ssisssssi',post('patient_name'),post('blood_group'),$u,post('hospital'),post('contact_name'),post('mobile'),post('email'),post('reason'),(($_SESSION['role']??'')==='user'?$_SESSION['id']:null)))
  { msg('Request submitted. Reference ID: #'.$db->insert_id.'. Our staff will contact you.'); $_POST=[]; }
  else msg('Could not save request.',false);
}?>
<div class="card form"><h2>Request for Blood Units</h2><form method="post">
<?php field('Patient Name','patient_name'); field('Blood Group Needed','blood_group','text',true,$GROUPS); field('Units Required','units','number',true,null,'min="1"');
field('Hospital Name','hospital'); field('Contact Person','contact_name'); field('Mobile Number','mobile','text',true,null,'pattern="[0-9]{10}"');
field('Email','email','email',false); field('Reason / Details','reason','text',false); ?>
<button>Submit Request</button></form></div><?php pfoot(); ?>
