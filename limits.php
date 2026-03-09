<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
$user = require_role(['district_admin', 'region_admin']);

if (is_post()) {
    verify_csrf();
    $areaId = (int)($_POST['area_id'] ?? 0);
    $limitAmount = (float)($_POST['limit_amount'] ?? 0);
    $start = $_POST['period_start'] ?? null;
    $end = $_POST['period_end'] ?? null;
    $note = trim($_POST['note'] ?? '');

    $stmt = db()->prepare('INSERT INTO area_water_limits (area_id, district_admin_id, limit_amount, used_amount, period_start, period_end, status, note) VALUES (?, ?, ?, 0, ?, ?, "active", ?)');
    $stmt->execute([$areaId, $user['id'], $limitAmount, $start, $end, $note ?: null]);

    flash('success', 'Limit saqlandi');
    redirect('/admin/limits.php');
}

$areas = db()->query('SELECT id, name_uz FROM areas ORDER BY name_uz')->fetchAll();
$rows = db()->query('SELECT awl.*, a.name_uz AS area_name FROM area_water_limits awl JOIN areas a ON a.id = awl.area_id ORDER BY awl.id DESC')->fetchAll();

render_header('Hudud limitlari');
render_sidebar();
?>
<div class="content">
    <h1>Hudud limitlari</h1>

    <div class="card form-card">
        <form method="post">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <label>Hudud</label>
            <select name="area_id" required>
                <?php foreach ($areas as $area): ?>
                    <option value="<?= e((string)$area['id']) ?>"><?= e($area['name_uz']) ?></option>
                <?php endforeach; ?>
            </select>
            <label>Limit</label>
            <input type="number" step="0.01" name="limit_amount" required>
            <label>Boshlanish</label>
            <input type="date" name="period_start" required>
            <label>Tugash</label>
            <input type="date" name="period_end" required>
            <label>Izoh</label>
            <textarea name="note"></textarea>
            <button type="submit">Saqlash</button>
        </form>
    </div>

    <table>
        <tr><th>Hudud</th><th>Limit</th><th>Davr</th><th>Holat</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['area_name']) ?></td>
                <td><?= e((string)$r['limit_amount']) ?> m³</td>
                <td><?= e($r['period_start']) ?> - <?= e($r['period_end']) ?></td>
                <td><?= e($r['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>