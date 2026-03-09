<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
require_role(['region_admin']);

$rows = db()->query('SELECT id, full_name, phone, login, role, status, created_at FROM users ORDER BY id DESC')->fetchAll();

render_header('Foydalanuvchilar');
render_sidebar();
?>
<div class="content">
    <h1>Foydalanuvchilar</h1>
    <table>
        <tr><th>ID</th><th>F.I.Sh.</th><th>Telefon</th><th>Login</th><th>Rol</th><th>Holat</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td>#<?= e((string)$r['id']) ?></td>
                <td><?= e($r['full_name']) ?></td>
                <td><?= e($r['phone']) ?></td>
                <td><?= e($r['login']) ?></td>
                <td><?= e($r['role']) ?></td>
                <td><?= e($r['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php render_footer(); ?>
