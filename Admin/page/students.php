<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$students = $conn->prepare(
    'SELECT id, name, email, id_card, phone, gender, date_of_birth, place_of_birth
     FROM tbl_register WHERE role = :role ORDER BY name'
);
$students->execute(['role' => 'Student']);
$students = $students->fetchAll();

ui_page_start('Students', 'Admin', 'students');
?>
<section class="page-heading">
    <div><h2>Students</h2><p>Review registered student accounts and profile details.</p></div>
</section>
<section class="panel">
    <div class="panel-header"><h3>Student directory</h3><span class="badge"><?php echo count($students); ?> accounts</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>ID card</th><th>Phone</th><th>Gender</th><th>Birth date</th></tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><strong><?php echo ui_escape($student['name']); ?></strong></td>
                    <td><?php echo ui_escape($student['email']); ?></td>
                    <td><?php echo ui_escape($student['id_card'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($student['phone'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($student['gender'] ?? '-'); ?></td>
                    <td><?php echo ui_escape($student['date_of_birth'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?><tr><td colspan="6"><div class="empty-state">No students are registered.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
