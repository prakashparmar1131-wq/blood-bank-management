BLOOD BANK MANAGEMENT SYSTEM (PHP + MySQL)

SETUP (WAMP)
1. Is folder "blood_bank_management" ne C:\xampp\htdocs\ (XAMPP) ya C:\wamp64\www\ (WAMP) ma copy karo.
2. phpMyAdmin kholo -> Import -> database.sql select karo -> Go.
3. Browser ma kholo: http://localhost/blood_bank_management/setup.php
   (admin user banse: admin / admin123). Pachi setup.php DELETE kari do.
4. Website: http://localhost/blood_bank_management/
5. Admin login: http://localhost/blood_bank_management/login.php

DB settings: config/db.php (default user root, empty password)

STAFF PHOTOS (optional): images/ folder ma prakash.jpg, bhumit.jpg, nitesh.jpg nakho.
Photo na hoy to name no pehlo akshar dekhase.

THEME COLOR: css/style.css ma --primary: #8B0000 (dark red).

NOTE: Tables auto-create thay chhe (config/db.php). Import na karyu hoy to pan chalse.
Default admin: admin / admin123
