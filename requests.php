<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
$user = require_role(['area_admin', 'district_admin', 'region_admin']);

if (is_post()) {
    verify_csrf();
    $requestId = (int)($_POST['request_id'] ?? 0);
    $status = $_POST['status'] ?? 'in_review';
    $approvedAmount = (float)($_POST['approved_amount'] ?? 0);
    $rejectReason = trim($_POST['reject_reason'] ?? '');

    $stmt = db()->prepare('UPDATE water_requests SET status = ?, approved_amount = ?, reject_reason = ? WHERE id = ?');
    $stmt->execute([$status, $approvedAmount, $rejectReason ?: null, $requestId]);

    flash('success', 'Ariza yangilandi');
    redirect('/admin/requests.php');
}

$sql = 'SELECT wr.*, u.full_name, c.farm_name
        FROM water_requests wr
        JOIN consumers c ON c.id = wr.consumer_id
        JOIN users u ON u.id = c.user_id
        ORDER BY wr.id DESC';
$rows = db()->query($sql)->fetchAll();

render_header('Arizalarni boshqarish');
render_sidebar();
?>
<div class="content">
    <h1>Arizalarni boshqarish</h1>

    <?php foreach (get_flashes() as $flash): ?>
        <div class="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <table>
        <tr><th>ID</th><th>Iste'molchi</th><th>So'ralgan</th><th>Holat</th><th>Amal</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td>#<?= e((string)$r['id']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td><?= e((string)$r['requested_amount']) ?> m³</td>
                <td><?= e($r['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="request_id" value="<?= e((string)$r['id']) ?>">
                        <select name="status">
                            <option value="in_review">Ko'rib chiqilmoqda</option>
                            <option value="approved">Tasdiqlash</option>
                            <option value="rejected">Rad etish</option>
                        </select>
                        <input type="number" step="0.01" name="approved_amount" placeholder="Tasdiqlangan miqdor">
                        <input type="text" name="reject_reason" placeholder="Sabab">
                        <button type="submit">Saqlash</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>