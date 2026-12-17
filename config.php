<?php
// Database connection + helper functions (used by every page)
if (session_status() === PHP_SESSION_NONE) session_start();
mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli('localhost', 'root', '', 'blood_bank');
if ($db->connect_error) die('Database connection failed. Start MySQL in XAMPP and import database/blood_bank.sql in phpMyAdmin.');
$db->set_charset('utf8mb4');

$GROUPS = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function run($sql, $t = '', ...$p){            // INSERT / UPDATE / DELETE
    global $db; $st = $db->prepare($sql); if (!$st) return false;
    if ($t) $st->bind_param($t, ...$p);
    return $st->execute();
}
function rows($sql, $t = '', ...$p){           // SELECT many rows
    global $db; $st = $db->prepare($sql); if (!$st) return [];
    if ($t) $st->bind_param($t, ...$p);
    $st->execute(); $r = $st->get_result();
    return $r ? $r->fetch_all(MYSQLI_ASSOC) : [];
}
function one($sql, $t = '', ...$p){ $r = rows($sql, $t, ...$p); return $r ? $r[0] : null; }
function msg($text, $ok = true){ echo '<div class="msg '.($ok?'ok':'bad').'">'.e($text).'</div>'; }

// Create the default admin on first run (password is stored hashed)
$c = $db->query("SELECT COUNT(*) c FROM admins");
if ($c && (int)$c->fetch_assoc()['c'] === 0) {
    run("INSERT INTO admins(name,email,password) VALUES(?,?,?)", 'sss',
        'Administrator', 'nd@gmail.com', password_hash('n@d123', PASSWORD_DEFAULT));
}

// Common login check used by admin / staff / user login pages
function do_login($table, $role, $email, $pw){
    $u = one("SELECT * FROM $table WHERE email=?", 's', trim($email));
    if (!$u || !password_verify($pw, $u['password'])) return 'Invalid email or password.';
    if (isset($u['status']) && $u['status'] !== 'Active') return 'Your account is inactive. Contact the admin.';
    session_regenerate_id(true);
    $_SESSION = ['role'=>$role, 'id'=>$u['id'], 'name'=>$u['name'], 'csrf'=>bin2hex(random_bytes(16))];
    return '';
}

// ---- MAP FEATURE (Leaflet + OpenStreetMap: free, no API key) ----
// Auto-add latitude / longitude columns on older databases (runs only once)
foreach (['blood_centres', 'camps'] as $t) {
    $x = $db->query("SHOW COLUMNS FROM $t LIKE 'latitude'");
    if ($x && $x->num_rows === 0) $db->query("ALTER TABLE $t ADD COLUMN latitude DECIMAL(10,7) NULL, ADD COLUMN longitude DECIMAL(10,7) NULL");
}
function map_head(){   // Leaflet library (loaded from CDN)
    return '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"><script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>';
}
function coord($key, $min, $max){   // read a latitude/longitude from POST, null if empty or invalid
    $v = trim($_POST[$key] ?? '');
    if ($v === '' || !is_numeric($v)) return null;
    $f = (float)$v;
    return ($f < $min || $f > $max) ? null : $f;
}
function directions_url($lat, $lng){ return 'https://www.google.com/maps/dir/?api=1&destination='.(float)$lat.','.(float)$lng; }
function dir_link($r){   // "Directions" link for a table row (centre / camp)
    if (($r['latitude'] ?? null) === null || ($r['longitude'] ?? null) === null) return '&mdash;';
    return '<a href="'.e(directions_url($r['latitude'], $r['longitude'])).'" target="_blank" rel="noopener">🧭 Directions</a>';
}

// One-click link that opens the Suigam location directly in Google Maps (app on phone, website on PC)
define('SUIGAM_MAP_URL', 'https://www.google.com/maps/search/?api=1&query=Suigam%2C+Gujarat%2C+India');
