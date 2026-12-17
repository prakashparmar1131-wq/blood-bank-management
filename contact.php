<?php require 'pub.php'; phead('Contact Us');
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(run("INSERT INTO messages(name,email,subject,message) VALUES(?,?,?,?)",'ssss',post('name'),post('email'),post('subject'),post('message')))
  { msg('Message sent. Thank you!'); $_POST=[]; } else msg('Could not send.',false);
}?>
<div class="card form"><h2>Contact Us</h2><form method="post">
<?php field('Your Name','name'); field('Email','email','email'); field('Subject','subject','text',false); field('Message','message','textarea'); ?>
<button>Send</button></form></div><?php pfoot(); ?>
