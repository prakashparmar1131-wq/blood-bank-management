<?php require 'pub.php'; phead('Home');
$stock = rows("SELECT * FROM blood_units ORDER BY id");
$camps = rows("SELECT * FROM camps WHERE camp_date>=CURDATE() ORDER BY camp_date LIMIT 8");
$cent  = rows("SELECT * FROM blood_centres ORDER BY name");
?>
<div class="hero"><h1>Donate Blood. Save Lives.</h1><p>One donation can save up to three lives.</p>
<a href="register_donor.php">Become a Donor</a><a href="request_blood.php">Request Blood</a><a href="donate_fund.php">Donate Now</a><a href="map.php">📍 View Map</a><a href="<?=SUIGAM_MAP_URL?>" target="_blank" rel="noopener">🧭 Suigam Location</a></div>
<h2>Blood Units Available</h2>
<div class="stock"><?php foreach($stock as $s) echo '<div><b>'.e($s['blood_group']).'</b>'.e($s['units']).' units</div>'; ?></div>
<div class="card"><h2>Upcoming Blood Donation Camps</h2><p><a href="map.php">📍 View camps and centres on map</a></p><div class="tw"><table><tr><th>Date</th><th>Camp</th><th>Venue</th><th>District</th><th>Map</th></tr>
<?php foreach($camps as $c) echo '<tr><td>'.e($c['camp_date']).'</td><td>'.e($c['title']).'</td><td>'.e($c['venue']).'</td><td>'.e($c['district']).'</td><td>'.dir_link($c).'</td></tr>';
if(!$camps) echo '<tr><td colspan="5" class="empty">No upcoming camps</td></tr>'; ?></table></div></div>
<div class="card"><h2>Blood Centres</h2><div class="tw"><table><tr><th>Name</th><th>Address</th><th>District</th><th>Phone</th><th>Map</th></tr>
<?php foreach($cent as $c) echo '<tr><td>'.e($c['name']).'</td><td>'.e($c['address']).'</td><td>'.e($c['district']).'</td><td>'.e($c['phone']).'</td><td>'.dir_link($c).'</td></tr>'; ?></table></div></div>
<?php pfoot(); ?>
