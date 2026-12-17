<?php require 'pub.php'; phead('Donate Now');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $amt=(float)post('amount'); $pan=strtoupper(post('pan'));
  if($amt<1) msg('Enter a valid amount.',false);
  elseif($pan!=='' && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/',$pan)) msg('Invalid PAN number format (e.g. ABCDE1234F).',false);
  elseif(!preg_match('/^[0-9]{10}$/',post('mobile'))) msg('Enter a valid 10 digit mobile number.',false);
  elseif(run("INSERT INTO fund_donations(initials,full_name,gender,address,district,state,pincode,pan,mobile,email,purpose,amount,remarks) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)",
     'sssssssssssds',post('initials'),post('full_name'),post('gender'),post('address'),post('district'),post('state'),post('pincode'),$pan,post('mobile'),post('email'),post('purpose'),$amt,post('remarks')))
  { msg('Thank you! Your donation pledge of Rs. '.number_format($amt,2).' is recorded. Receipt no. #'.$db->insert_id); $_POST=[]; } else msg('Could not save.',false);
}?>
<div class="card form"><h2>Donate Now</h2><p>Enter payment details (pledge is recorded in the system; no live payment gateway is connected in this college project).</p><form method="post">
<?php field('Payment Category / Purpose','purpose','text',true,['Disaster Relief','Blood Services','General Donation','Thalassemia Care']);
field('Initials','initials','text',true,['Mr.','Mrs.','Ms.','Dr.']); field('Full Name','full_name'); field('Gender','gender','text',true,['Male','Female','Other']);
field('Complete Address','address'); field('District Name','district'); field('State Name','state'); field('Pin Code','pincode','text',true,null,'pattern="[0-9]{6}"');
field('PAN Number','pan','text',false,null,'maxlength="10"'); field('Mobile Number','mobile','text',true,null,'pattern="[0-9]{10}"'); field('Email Address','email','email');
field('Amount (INR)','amount','number',true,null,'min="1" step="0.01"'); field('Remarks','remarks','text',false); ?>
<button>Proceed</button></form></div><?php pfoot(); ?>
