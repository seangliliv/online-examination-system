<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Student');

$studentId = (int) $_SESSION['id'];
$statement = $conn->prepare(
    'SELECT s.*, m.name AS major_name, d.name AS department_name, se.joined_at
     FROM subject_enrollments se
     JOIN subjects s ON s.id = se.subject_id
     JOIN majors m ON m.id = s.major_id
     JOIN departments d ON d.id = m.department_id
     WHERE se.student_id = :student_id
     ORDER BY d.name, m.name, s.name'
);
$statement->execute(['student_id' => $studentId]);
$subjects = $statement->fetchAll();

ui_page_start('My subjects', 'Student', 'subjects');
?>
<section class="page-heading">
    <div><h2>My subjects</h2><p>Subjects linked to your account.</p></div>
    <a class="button" href="s_homepage.php">Join another subject</a>
</section>
<section class="panel">
    <div class="panel-header"><h3>Subject list</h3><span class="badge"><?php echo count($subjects); ?> subjects</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Subject</th><th>Major</th><th>Department</th><th>Access code</th><th>Joined</th></tr></thead>
            <tbody>
            <?php foreach ($subjects as $subject): ?>
                <tr>
                    <td><strong><?php echo ui_escape($subject['name']); ?></strong></td>
                    <td><?php echo ui_escape($subject['major_name']); ?></td>
                    <td><?php echo ui_escape($subject['department_name']); ?></td>
                    <td><span class="badge"><?php echo ui_escape($subject['access_code']); ?></span></td>
                    <td><?php echo ui_escape($subject['joined_at']); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$subjects): ?><tr><td colspan="5"><div class="empty-state">Join a subject using an access code.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
