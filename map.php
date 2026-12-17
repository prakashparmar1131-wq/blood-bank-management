<?php require 'pub.php'; phead('Map');
// Only rows that have a location can be shown on the map
$centres = rows("SELECT id,name,address,district,state,phone,latitude,longitude FROM blood_centres WHERE latitude IS NOT NULL AND longitude IS NOT NULL ORDER BY name");
$camps   = rows("SELECT id,title,venue,district,state,camp_date,organizer,latitude,longitude FROM camps WHERE camp_date>=CURDATE() AND latitude IS NOT NULL AND longitude IS NOT NULL ORDER BY camp_date");
$F = JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE;
echo map_head(); ?>
<div class="card">
<h2>📍 Blood Centres &amp; Camps Map</h2>
<div class="maptools">
  <label><input type="checkbox" id="fc" checked> 🩸 Blood centres (<?=count($centres)?>)</label>
  <label><input type="checkbox" id="fk" checked> ⛺ Upcoming camps (<?=count($camps)?>)</label>
  <a class="btn2" href="<?=SUIGAM_MAP_URL?>" target="_blank" rel="noopener" style="margin:0;text-decoration:none;padding:6px 12px;font-size:13px">🧭 Open Suigam in Google Maps</a>
  <button type="button" class="sm" id="near">📡 Find nearest centre</button>
  <button type="button" class="sm green" id="live">🔴 Start live location</button>
  <label><input type="checkbox" id="follow" checked> Follow me</label>
  <span id="nearmsg"></span>
</div>
<div id="map"></div>
</div>
<script>
var centres = <?=json_encode($centres,$F)?>, camps = <?=json_encode($camps,$F)?>;
var map = L.map('map').setView([22.3, 71.5], 6);               // default view: Gujarat / India
var street = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19, attribution:'&copy; OpenStreetMap contributors'}).addTo(map);
var satellite = L.layerGroup([
  L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {maxZoom:19, attribution:'Tiles &copy; Esri, Maxar, Earthstar Geographics'}),
  L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {maxZoom:19})   // place names on top of satellite
]);
L.control.layers({'🗺️ Street map': street, '🛰️ Satellite': satellite}, null, {position:'topright'}).addTo(map);

function pin(emoji, color){
  return L.divIcon({className:'pin', html:'<span style="background:'+color+'"><i>'+emoji+'</i></span>', iconSize:[34,34], iconAnchor:[17,34], popupAnchor:[0,-30]});
}
function line(label, value){            // safe text (no innerHTML)
  if(!value) return null;
  var d = document.createElement('div'), b = document.createElement('b');
  b.textContent = label + ': '; d.appendChild(b); d.appendChild(document.createTextNode(value)); return d;
}
function popup(title, lines, lat, lng){
  var box = document.createElement('div'), h = document.createElement('h4');
  h.textContent = title; box.appendChild(h);
  lines.forEach(function(l){ if(l) box.appendChild(l); });
  var a = document.createElement('a');
  a.href = 'https://www.google.com/maps/dir/?api=1&destination=' + lat + ',' + lng;
  a.target = '_blank'; a.rel = 'noopener'; a.textContent = '🧭 Get directions';
  box.appendChild(a); return box;
}

var gc = L.layerGroup().addTo(map), gk = L.layerGroup().addTo(map), all = [];
centres.forEach(function(c){
  var lat = parseFloat(c.latitude), lng = parseFloat(c.longitude); all.push([lat, lng]);
  L.marker([lat, lng], {icon: pin('🩸', '#c62828')}).addTo(gc)
   .bindPopup(popup(c.name, [line('Address', c.address), line('District', c.district), line('Phone', c.phone)], lat, lng));
});
camps.forEach(function(k){
  var lat = parseFloat(k.latitude), lng = parseFloat(k.longitude); all.push([lat, lng]);
  L.marker([lat, lng], {icon: pin('⛺', '#1565c0')}).addTo(gk)
   .bindPopup(popup(k.title, [line('Date', k.camp_date), line('Venue', k.venue), line('District', k.district), line('Organizer', k.organizer)], lat, lng));
});
if(all.length) map.fitBounds(all, {padding:[40,40], maxZoom:14});

document.getElementById('fc').onchange = function(){ this.checked ? map.addLayer(gc) : map.removeLayer(gc); };
document.getElementById('fk').onchange = function(){ this.checked ? map.addLayer(gk) : map.removeLayer(gk); };

// ---- visitor's location: nearest centre + live tracking ----
var you = null, acc = null, watchId = null, firstFix = true;
var out = document.getElementById('nearmsg'), liveBtn = document.getElementById('live'), follow = document.getElementById('follow');
function km(a, b, c, d){                                       // straight-line distance (haversine)
  var r = Math.PI/180, x = (c-a)*r, y = (d-b)*r;
  var h = Math.sin(x/2)*Math.sin(x/2) + Math.cos(a*r)*Math.cos(c*r)*Math.sin(y/2)*Math.sin(y/2);
  return 12742 * Math.asin(Math.sqrt(h));
}
function nearest(me){
  var best = null, bd = Infinity;
  centres.forEach(function(c){ var d = km(me[0], me[1], parseFloat(c.latitude), parseFloat(c.longitude)); if(d < bd){ bd = d; best = c; } });
  return best ? {c: best, d: bd} : null;
}
function showMe(p){                                            // draw / move the blue dot + accuracy circle
  var me = [p.coords.latitude, p.coords.longitude];
  if(!you){
    acc = L.circle(me, {radius: p.coords.accuracy, color:'#1976d2', weight:1, fillColor:'#1976d2', fillOpacity:0.12}).addTo(map);
    you = L.circleMarker(me, {radius:8, color:'#fff', weight:3, fillColor:'#1976d2', fillOpacity:1}).addTo(map).bindTooltip('You are here (live)');
  } else { you.setLatLng(me); acc.setLatLng(me); acc.setRadius(p.coords.accuracy); }
  var n = nearest(me);
  out.textContent = (n ? 'Nearest centre: ' + n.c.name + ' (about ' + n.d.toFixed(1) + ' km, straight line). ' : 'No blood centre has a location yet. ')
                  + 'Accuracy about ' + Math.round(p.coords.accuracy) + ' m';
  return {me: me, n: n};
}
function clearMe(){ if(you){ map.removeLayer(you); map.removeLayer(acc); you = acc = null; } }
function geoError(e){
  out.textContent = e.code === 1 ? 'Location permission denied. Please allow location access.' : 'Could not get your location. Turn on GPS / internet and try again.';
  stopLive();
}
function stopLive(){
  if(watchId !== null){ navigator.geolocation.clearWatch(watchId); watchId = null; }
  liveBtn.textContent = '🔴 Start live location'; liveBtn.className = 'sm green';
}
document.getElementById('near').onclick = function(){          // one-time
  if(!navigator.geolocation){ out.textContent = 'Your browser does not support location.'; return; }
  out.textContent = 'Finding your location...';
  navigator.geolocation.getCurrentPosition(function(p){
    var r = showMe(p);
    map.fitBounds(r.n ? [r.me, [parseFloat(r.n.c.latitude), parseFloat(r.n.c.longitude)]] : [r.me, r.me], {padding:[60,60], maxZoom:16});
  }, geoError, {enableHighAccuracy:true, timeout:20000});
};
liveBtn.onclick = function(){                                  // continuous live tracking
  if(watchId !== null){ stopLive(); clearMe(); out.textContent = 'Live location stopped.'; return; }
  if(!navigator.geolocation){ out.textContent = 'Your browser does not support location.'; return; }
  out.textContent = 'Starting live location...'; firstFix = true;
  liveBtn.textContent = '⏹ Stop live location'; liveBtn.className = 'sm grey';
  watchId = navigator.geolocation.watchPosition(function(p){
    var r = showMe(p);
    if(firstFix){ firstFix = false; map.fitBounds(r.n ? [r.me, [parseFloat(r.n.c.latitude), parseFloat(r.n.c.longitude)]] : [r.me, r.me], {padding:[60,60], maxZoom:16}); }
    else if(follow.checked) map.panTo(r.me);
  }, geoError, {enableHighAccuracy:true, maximumAge:5000, timeout:20000});
};
</script>
<?php pfoot(); ?>
