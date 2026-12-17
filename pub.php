<?php
// Public site layout + form helpers
require_once __DIR__.'/config.php';
function phead($t){
  echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).' - Blood Bank Management</title><link rel="stylesheet" href="assets/style.css"></head><body>
  <header class="site"><a class="brand" href="index.php">🩸 Blood Bank Management</a><nav>
  <a href="index.php">Home</a><a href="register_donor.php">Become a Donor</a><a href="request_blood.php">Request Blood</a>
  <a href="camp_request.php">Request a Camp</a><a href="donate_fund.php">Donate Now</a><a href="map.php">Map</a><a href="contact.php">Contact</a><a class="btn" href="login.php">Login</a></nav></header><main>';
}
function pfoot(){ echo '</main><footer>Blood Bank Management &middot; Project by Prakash Parmar &amp; Nitesh Prajapati &middot; Group 6 &middot; Adarsh High School</footer></body></html>'; }
function field($label,$name,$type='text',$req=true,$opts=null,$extra=''){
  $v = e($_POST[$name] ?? ''); $r = $req ? ' required' : '';
  echo '<label>'.e($label).($req?' *':'').'</label>';
  if (is_array($opts)) { echo '<select name="'.$name.'"'.$r.'><option value="">-- Select --</option>';
    foreach ($opts as $o) echo '<option'.(($_POST[$name]??'')===$o?' selected':'').'>'.e($o).'</option>'; echo '</select>'; }
  elseif ($type==='textarea') echo '<textarea name="'.$name.'" rows="4"'.$r.'>'.$v.'</textarea>';
  else echo '<input type="'.$type.'" name="'.$name.'" value="'.$v.'"'.$r.' '.$extra.'>';
}
function post($k){ return trim($_POST[$k] ?? ''); }
