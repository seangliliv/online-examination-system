<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$subjects = $conn->query(
    'SELECT s.*, m.name AS major_name, d.name AS department_name
     FROM subjects s
     JOIN majors m ON m.id = s.major_id
     JOIN departments d ON d.id = m.department_id
     ORDER BY d.name, m.name, s.name'
)->fetchAll();

ui_page_start('Subjects', 'Teacher', 'subjects');
?>
<section class="page-heading"><div><h2>Subjects</h2><p>Subjects available for examination setup.</p></div></section>
<section class="panel">
    <div class="panel-header"><h3>Subject directory</h3><span class="badge"><?php echo count($subjects); ?> subjects</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Subject</th><th>Major</th><th>Department</th><th>Access code</th></tr></thead>
            <tbody>
            <?php foreach ($subjects as $subject): ?>
                <tr>
                    <td><strong><?php echo ui_escape($subject['name']); ?></strong></td>
                    <td><?php echo ui_escape($subject['major_name']); ?></td>
                    <td><?php echo ui_escape($subject['department_name']); ?></td>
                    <td><span class="badge"><?php echo ui_escape($subject['access_code']); ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$subjects): ?><tr><td colspan="4"><div class="empty-state">No subjects are available.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
