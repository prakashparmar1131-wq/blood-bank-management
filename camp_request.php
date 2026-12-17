<?php require 'pub.php'; phead('Request a Camp');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!preg_match('/^[0-9]{10}$/',post('mobile'))) msg('Enter a valid 10 digit mobile number.',false);
  elseif(post('proposed_date')<date('Y-m-d')) msg('Proposed date cannot be in the past.',false);
  elseif(run("INSERT INTO camp_requests(org_name,contact_person,mobile,email,venue,proposed_date,expected_donors) VALUES(?,?,?,?,?,?,?)",
     'ssssssi',post('org_name'),post('contact_person'),post('mobile'),post('email'),post('venue'),post('proposed_date'),(int)post('expected_donors')))
  { msg('Camp request sent. We will confirm soon.'); $_POST=[]; } else msg('Could not save request.',false);
}?>
<div class="card form"><h2>Request for Blood Donation Camp</h2><form method="post">
<?php field('Organisation Name','org_name'); field('Contact Person','contact_person'); field('Mobile Number','mobile','text',true,null,'pattern="[0-9]{10}"');
field('Email','email','email',false); field('Venue','venue'); field('Proposed Date','proposed_date','date'); field('Expected Donors','expected_donors','number',false); ?>
<button>Send Request</button></form></div><?php pfoot(); ?>
