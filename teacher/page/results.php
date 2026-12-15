<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$teacherId = (int) $_SESSION['id'];
$statement = $conn->prepare(
    'SELECT a.*, u.name AS student_name, u.email, e.title AS exam_title, s.name AS subject_name
     FROM exam_attempts a
     JOIN tbl_register u ON u.id = a.student_id
     JOIN exams e ON e.id = a.exam_id
     JOIN subjects s ON s.id = e.subject_id
     WHERE e.teacher_id = :teacher_id
     ORDER BY a.submitted_at DESC NULLS LAST, a.started_at DESC'
);
$statement->execute(['teacher_id' => $teacherId]);
$attempts = $statement->fetchAll();

ui_page_start('Results', 'Teacher', 'results');
?>
<section class="page-heading"><div><h2>Student results</h2><p>Review submitted examination attempts.</p></div></section>
<section class="panel">
    <div class="panel-header"><h3>Result list</h3><span class="badge"><?php echo count($attempts); ?> attempts</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Student</th><th>Examination</th><th>Subject</th><th>Score</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
            <?php foreach ($attempts as $attempt): ?>
                <tr>
                    <td><strong><?php echo ui_escape($attempt['student_name']); ?></strong><br><small><?php echo ui_escape($attempt['email']); ?></small></td>
                    <td><?php echo ui_escape($attempt['exam_title']); ?></td>
                    <td><?php echo ui_escape($attempt['subject_name']); ?></td>
                    <td><strong><?php echo ui_escape(ui_score($attempt['score'], $attempt['max_score'])); ?></strong></td>
                    <td><span class="badge <?php echo $attempt['status'] === 'Submitted' ? 'success' : 'warning'; ?>"><?php echo ui_escape($attempt['status']); ?></span></td>
                    <td><?php echo ui_escape($attempt['submitted_at'] ?? '-'); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$attempts): ?><tr><td colspan="6"><div class="empty-state">No examination attempts have been submitted.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
