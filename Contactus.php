<?php
require_once 'config/db.php';
include 'includes/header.php';

// Photo optional: put prakash.jpg / bhumit.jpg / nitesh.jpg / navin.jpg in the images/ folder.
$staff = [
    ['name' => 'Prakash Parmar',    'role' => 'Blood Bank Staff', 'photo' => 'images/prakash.jpg'],
    ['name' => 'Bhumit Dabhani',    'role' => 'Blood Bank Staff', 'photo' => 'images/bhumit.jpg'],
    ['name' => 'Nitesh Prajapati',  'role' => 'Blood Bank Staff', 'photo' => 'images/nitesh.jpg'],
    ['name' => 'Navin Dave',        'role' => 'Blood Bank Staff', 'photo' => 'images/navin.jpg'],
];
?>
<div class="card">
    <h2>Contact Us</h2>
    <p>Blood Bank Management Center &mdash; open 24x7 for emergencies.</p>
    <p style="margin-top:.6rem;">&#128222; Helpline: +91 00000 00000 &nbsp;|&nbsp; &#9993; Email: bloodbank@example.com</p>
</div>

<div class="card">
    <h2>Our Staff</h2>
    <div class="staff-grid">
        <?php foreach ($staff as $s):
            $initial = strtoupper(substr($s['name'], 0, 1)); ?>
            <div class="staff-card">
                <div class="avatar">
                    <?php if (file_exists(__DIR__ . '/' . $s['photo'])): ?>
                        <img src="<?= htmlspecialchars($s['photo']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
                    <?php else: ?>
                        <?= $initial ?>
                    <?php endif; ?>
                </div>
                <h3><?= htmlspecialchars($s['name']) ?></h3>
                <p><?= htmlspecialchars($s['role']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
