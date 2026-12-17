<?php require 'pub.php'; phead('Become a Donor'); $m='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $age=(int)post('age');
  if($age<18||$age>65) msg('Donor age must be between 18 and 65.',false);
  elseif(!preg_match('/^[0-9]{10}$/',post('mobile'))) msg('Enter a valid 10 digit mobile number.',false);
  elseif(!in_array(post('blood_group'),$GROUPS)) msg('Select a blood group.',false);
  else { $ok=run("INSERT INTO donors(full_name,gender,age,blood_group,mobile,email,address,district,state,pincode) VALUES(?,?,?,?,?,?,?,?,?,?)",
        'ssisssssss',post('full_name'),post('gender'),$age,post('blood_group'),post('mobile'),post('email'),post('address'),post('district'),post('state'),post('pincode'));
    if($ok){ msg('Thank you! You are registered as a blood donor.'); $_POST=[]; } else msg('Could not save. Try again.',false); }
}?>
<div class="card form"><h2>Become a Blood Donor</h2><form method="post">
<?php field('Full Name','full_name'); field('Gender','gender','text',true,['Male','Female','Other']); field('Age','age','number',true,null,'min="18" max="65"');
field('Blood Group','blood_group','text',true,$GROUPS); field('Mobile Number','mobile','text',true,null,'pattern="[0-9]{10}"'); field('Email','email','email',false);
field('Complete Address','address'); field('District','district'); field('State','state'); field('Pin Code','pincode','text',false,null,'pattern="[0-9]{6}"'); ?>
<button>Register</button></form></div><?php pfoot(); ?>
