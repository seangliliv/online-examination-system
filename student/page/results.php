<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Student');

$studentId = (int) $_SESSION['id'];
$statement = $conn->prepare(
    'SELECT a.*, e.title AS exam_title, s.name AS subject_name
     FROM exam_attempts a
     JOIN exams e ON e.id = a.exam_id
     JOIN subjects s ON s.id = e.subject_id
     WHERE a.student_id = :student_id
     ORDER BY a.submitted_at DESC NULLS LAST, a.started_at DESC'
);
$statement->execute(['student_id' => $studentId]);
$attempts = $statement->fetchAll();

ui_page_start('Results', 'Student', 'results');
?>
<section class="page-heading"><div><h2>My results</h2><p>Review scores from your examination attempts.</p></div></section>
<section class="exam-grid">
    <?php foreach ($attempts as $attempt): ?>
        <article class="exam-card">
            <span class="badge"><?php echo ui_escape($attempt['subject_name']); ?></span>
            <h3><?php echo ui_escape($attempt['exam_title']); ?></h3>
            <p>Status: <?php echo ui_escape($attempt['status']); ?></p>
            <h2><?php echo ui_escape(ui_score($attempt['score'], $attempt['max_score'])); ?></h2>
            <small><?php echo ui_escape($attempt['submitted_at'] ?? 'Not submitted'); ?></small>
        </article>
    <?php endforeach; ?>
    <?php if (!$attempts): ?><div class="panel empty-state">No examination attempts are available yet.</div><?php endif; ?>
</section>
<?php ui_page_end(); ?>
