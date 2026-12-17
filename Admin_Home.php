<?php
require_once 'config/db.php';
require_admin();
include 'includes/header.php';

// Fetch stock levels
$stocks = $pdo->query("SELECT * FROM blood_stock ORDER BY blood_group ASC")->fetchAll();

// Handle donor search
$searchResults = [];
if (!empty($_GET['search_group'])) {
    $stmt = $pdo->prepare("SELECT full_name, blood_group, city, contact_number FROM donors WHERE blood_group = ?");
    $stmt->execute([$_GET['search_group']]);
    $searchResults = $stmt->fetchAll();
}
?>

<div class="card">
    <h2>Current Blood Inventory</h2>
    <div class="grid">
        <?php foreach ($stocks as $stock): ?>
            <div class="stock-card">
                <h3><?= htmlspecialchars($stock['blood_group']) ?></h3>
                <p><?= htmlspecialchars($stock['units_available']) ?> Units Left</p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <h2>Find Donors by Group</h2>
    <form method="GET" style="margin-top: 1rem;">
        <div class="form-group">
            <select name="search_group" required>
                <option value="">Select Blood Group</option>
                <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
                    <option value="<?= $g ?>" <?= (isset($_GET['search_group']) && $_GET['search_group'] === $g) ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Search Donors</button>
    </form>

    <?php if (isset($_GET['search_group'])): ?>
        <h3 style="margin-top: 2rem;">Available Donors for <?= htmlspecialchars($_GET['search_group']) ?></h3>
        <?php if (!empty($searchResults)): ?>
            <table>
                <thead>
                    <tr><th>Name</th><th>Blood Group</th><th>City</th><th>Contact</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($searchResults as $donor): ?>
                        <tr>
                            <td><?= htmlspecialchars($donor['full_name']) ?></td>
                            <td><?= htmlspecialchars($donor['blood_group']) ?></td>
                            <td><?= htmlspecialchars($donor['city']) ?></td>
                            <td><?= htmlspecialchars($donor['contact_number']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="margin-top: 1rem;">No registered donors found for this blood group.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
