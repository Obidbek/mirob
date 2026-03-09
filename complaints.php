<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
$user = require_role(['area_admin', 'district_admin', 'region_admin']);

if (is_post()) {
    verify_csrf();
    $id = (int)($_POST['complaint_id'] ?? 0);
    $status = $_POST['status'] ?? 'in_review';
    $note = trim($_POST['resolution_note'] ?? '');

    $stmt = db()->prepare('UPDATE complaints SET status = ?, reviewed_by = ?, reviewed_at = NOW(), resolution_note = ? WHERE id = ?');
    $stmt->execute([$status, $user['id'], $note ?: null, $id]);

    flash('success', 'Shikoyat yangilandi');
    redirect('/admin/complaints.php');
}

$sql = 'SELECT cp.*, u.full_name
        FROM complaints cp
        JOIN consumers c ON c.id = cp.consumer_id
        JOIN users u ON u.id = c.user_id
        ORDER BY cp.id DESC';
$rows = db()->query($sql)->fetchAll();

render_header('Shikoyatlar');
render_sidebar();
?>
<div class="content">
    <h1>Shikoyatlar</h1>
    <table>
        <tr><th>ID</th><th>Iste'molchi</th><th>Shikoyat</th><th>Holat</th><th>Amal</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td>#<?= e((string)$r['id']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td><?= e($r['complaint_text']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="complaint_id" value="<?= e((string)$r['id']) ?>">
                        <select name="status">
                            <option value="in_review">Ko'rib chiqilmoqda</option>
                            <option value="resolved">Hal qilindi</option>
                            <option value="rejected">Rad etildi</option>
                        </select>
                        <input type="text" name="resolution_note" placeholder="Izoh">
                        <button type="submit">Saqlash</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>