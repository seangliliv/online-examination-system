<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$teachers = $conn->prepare(
    'SELECT id, name, email, id_card, phone, gender, date_of_birth, place_of_birth
     FROM tbl_register WHERE role = :role ORDER BY name'
);
$teachers->execute(['role' => 'Teacher']);
$teachers = $teachers->fetchAll();

ui_page_start('Teachers', 'Admin', 'teachers');
?>
<section class="page-heading">
    <div><h2>Teachers</h2><p>Review registered teacher accounts and profile details.</p></div>
</section>
<section class="panel">
    <div class="panel-header"><h3>Teacher directory</h3><span class="badge"><?php echo count($teachers); ?> accounts</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>ID card</th><th>Phone</th><th>Gender</th><th>Place of birth</th></tr></thead>
            <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><strong><?php echo ui_escape($teacher['name']); ?></strong></td>
                    <td><?php echo ui_escape($teacher['email']); ?></td>
                    <td><?php echo ui_escape($teacher['id_card'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($teacher['phone'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($teacher['gender'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($teacher['place_of_birth'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$teachers): ?><tr><td colspan="6"><div class="empty-state">No teachers are registered.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
