<?php
require_once 'config/db.php';
require_admin();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group = $_POST['blood_group'] ?? '';
    $units = (int)($_POST['units'] ?? 0);
    if ($units >= 0) {
        $stmt = $pdo->prepare("UPDATE blood_stock SET units_available = ? WHERE blood_group = ?");
        $stmt->execute([$units, $group]);
        $msg = "Stock updated for $group.";
    }
}
$stocks = $pdo->query("SELECT * FROM blood_stock ORDER BY blood_group ASC")->fetchAll();
include 'includes/header.php';
?>
<div class="card">
    <h2>Manage Blood Stock</h2>
    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <table>
        <thead><tr><th>Blood Group</th><th>Units Available</th><th>Update</th></tr></thead>
        <tbody>
        <?php foreach ($stocks as $s): ?>
            <tr>
                <form method="POST">
                    <td><strong><?= htmlspecialchars($s['blood_group']) ?></strong>
                        <input type="hidden" name="blood_group" value="<?= htmlspecialchars($s['blood_group']) ?>"></td>
                    <td><input type="number" name="units" min="0" value="<?= (int)$s['units_available'] ?>" style="max-width:120px"></td>
                    <td><button type="submit" class="btn-small">Save</button></td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'includes/footer.php'; ?>
