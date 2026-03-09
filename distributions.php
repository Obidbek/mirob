<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
$user = require_role(['area_admin', 'district_admin', 'region_admin']);

if (is_post()) {
    verify_csrf();
    $requestId = (int)($_POST['water_request_id'] ?? 0);
    $amount = (float)($_POST['distributed_amount'] ?? 0);
    $status = $_POST['status'] ?? 'planned';
    $note = trim($_POST['note'] ?? '');

    $stmt = db()->prepare('INSERT INTO water_distributions (water_request_id, distributed_amount, distribution_date, distributed_by, status, note) VALUES (?, ?, CURDATE(), ?, ?, ?)');
    $stmt->execute([$requestId, $amount, $user['id'], $status, $note ?: null]);

    flash('success', 'Taqsimot saqlandi');
    redirect('/admin/distributions.php');
}

$requests = db()->query('SELECT wr.id, u.full_name, wr.approved_amount FROM water_requests wr JOIN consumers c ON c.id = wr.consumer_id JOIN users u ON u.id = c.user_id WHERE wr.status = "approved" ORDER BY wr.id DESC')->fetchAll();
$rows = db()->query('SELECT wd.*, u.full_name FROM water_distributions wd LEFT JOIN users u ON u.id = wd.distributed_by ORDER BY wd.id DESC')->fetchAll();

render_header('Suv taqsimoti');
render_sidebar();
?>
<div class="content">
    <h1>Suv taqsimoti</h1>

    <div class="card form-card">
        <form method="post">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <label>Ariza</label>
            <select name="water_request_id" required>
                <?php foreach ($requests as $req): ?>
                    <option value="<?= e((string)$req['id']) ?>">#<?= e((string)$req['id']) ?> - <?= e($req['full_name']) ?> (<?= e((string)$req['approved_amount']) ?> m³)</option>
                <?php endforeach; ?>
            </select>
            <label>Taqsimlangan miqdor</label>
            <input type="number" step="0.01" name="distributed_amount" required>
            <label>Holat</label>
            <select name="status">
                <option value="planned">Reja</option>
                <option value="partial">Qisman</option>
                <option value="completed">Tugallangan</option>
            </select>
            <label>Izoh</label>
            <textarea name="note"></textarea>
            <button type="submit">Saqlash</button>
        </form>
    </div>

    <table>
        <tr><th>ID</th><th>Ariza</th><th>Miqdor</th><th>Holat</th><th>Sana</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td>#<?= e((string)$r['id']) ?></td>
                <td>#<?= e((string)$r['water_request_id']) ?></td>
                <td><?= e((string)$r['distributed_amount']) ?> m³</td>
                <td><?= e($r['status']) ?></td>
                <td><?= e($r['distribution_date']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>