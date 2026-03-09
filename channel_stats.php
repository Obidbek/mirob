<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
require_role(['area_admin', 'district_admin', 'region_admin']);

$sql = "SELECT
            cn.name_uz AS canal_name,
            COUNT(DISTINCT c.id) AS consumers_count,
            COUNT(DISTINCT wr.id) AS requests_count,
            COALESCE(SUM(wr.requested_amount), 0) AS total_requested,
            COALESCE(SUM(wr.approved_amount), 0) AS total_approved,
            COALESCE(SUM(wd.distributed_amount), 0) AS total_distributed
        FROM canals cn
        LEFT JOIN consumers c ON c.canal_id = cn.id
        LEFT JOIN water_requests wr ON wr.consumer_id = c.id
        LEFT JOIN water_distributions wd ON wd.water_request_id = wr.id
        GROUP BY cn.id, cn.name_uz
        ORDER BY cn.name_uz";
$rows = db()->query($sql)->fetchAll();

render_header('Kanal statistikasi');
render_sidebar();
?>
<div class="content">
    <h1>Kanal statistikasi</h1>
    <table>
        <tr>
            <th>Kanal</th>
            <th>Iste'molchilar</th>
            <th>Arizalar</th>
            <th>So'ralgan</th>
            <th>Tasdiqlangan</th>
            <th>Taqsimlangan</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['canal_name']) ?></td>
                <td><?= e((string)$r['consumers_count']) ?></td>
                <td><?= e((string)$r['requests_count']) ?></td>
                <td><?= e((string)$r['total_requested']) ?> m³</td>
                <td><?= e((string)$r['total_approved']) ?> m³</td>
                <td><?= e((string)$r['total_distributed']) ?> m³</td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>