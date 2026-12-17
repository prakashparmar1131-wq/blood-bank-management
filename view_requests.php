<?php
require_once 'config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $req = $pdo->prepare("SELECT * FROM blood_requests WHERE id = ? AND status = 'Pending'");
    $req->execute([$id]);
    $r = $req->fetch();
    if ($r) {
        if ($action === 'approve') {
            // deduct stock only if enough units exist
            $upd = $pdo->prepare("UPDATE blood_stock SET units_available = units_available - ? WHERE blood_group = ? AND units_available >= ?");
            $upd->execute([$r['units'], $r['blood_group'], $r['units']]);
            if ($upd->rowCount() > 0) {
                $pdo->prepare("UPDATE blood_requests SET status='Approved' WHERE id=?")->execute([$id]);
            }
        } elseif ($action === 'reject') {
            $pdo->prepare("UPDATE blood_requests SET status='Rejected' WHERE id=?")->execute([$id]);
        }
    }
    header('Location: view_requests.php');
    exit;
}
$requests = $pdo->query("SELECT * FROM blood_requests ORDER BY id DESC")->fetchAll();
include 'includes/header.php';
?>
<div class="card">
    <h2>Blood Requests</h2>
    <?php if (!$requests): ?><p>No requests yet.</p><?php else: ?>
    <table>
        <thead><tr><th>Patient</th><th>Group</th><th>Units</th><th>Hospital</th><th>Contact</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($requests as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['patient_name']) ?></td>
                <td><?= htmlspecialchars($r['blood_group']) ?></td>
                <td><?= (int)$r['units'] ?></td>
                <td><?= htmlspecialchars($r['hospital']) ?></td>
                <td><?= htmlspecialchars($r['contact_number']) ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                <td>
                    <?php if ($r['status'] === 'Pending'): ?>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button name="action" value="approve" class="btn-small">Approve</button>
                        <button name="action" value="reject" class="btn-small" style="background:#444">Reject</button>
                    </form>
                    <?php else: ?>&mdash;<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
