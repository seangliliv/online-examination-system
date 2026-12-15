<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$students = $conn->query(
    'SELECT se.joined_at, u.name, u.email, s.name AS subject_name, s.access_code
     FROM subject_enrollments se
     JOIN tbl_register u ON u.id = se.student_id
     JOIN subjects s ON s.id = se.subject_id
     ORDER BY se.joined_at DESC'
)->fetchAll();

ui_page_start('Students', 'Teacher', 'students');
?>
<section class="page-heading"><div><h2>Student enrollments</h2><p>Students who joined subjects using access codes.</p></div></section>
<section class="panel">
    <div class="panel-header"><h3>Enrollment list</h3><span class="badge"><?php echo count($students); ?> enrollments</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Student</th><th>Email</th><th>Subject</th><th>Access code</th><th>Joined</th></tr></thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><strong><?php echo ui_escape($student['name']); ?></strong></td>
                    <td><?php echo ui_escape($student['email']); ?></td>
                    <td><?php echo ui_escape($student['subject_name']); ?></td>
                    <td><span class="badge"><?php echo ui_escape($student['access_code']); ?></span></td>
                    <td><?php echo ui_escape($student['joined_at']); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$students): ?><tr><td colspan="5"><div class="empty-state">No students have joined a subject.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
