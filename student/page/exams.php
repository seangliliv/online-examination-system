<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Student');

$studentId = (int) $_SESSION['id'];
$statement = $conn->prepare(
    'SELECT e.*, s.name AS subject_name, m.name AS major_name,
            (SELECT COUNT(*) FROM exam_questions q WHERE q.exam_id = e.id) AS question_count,
            a.status AS attempt_status
     FROM exams e
     JOIN subjects s ON s.id = e.subject_id
     JOIN majors m ON m.id = e.major_id
     JOIN subject_enrollments se ON se.subject_id = e.subject_id
     LEFT JOIN exam_attempts a ON a.exam_id = e.id AND a.student_id = :student_id
     WHERE se.student_id = :enrolled_student_id AND e.status = :published
     ORDER BY e.exam_date, e.shift'
);
$statement->execute([
    'student_id' => $studentId,
    'enrolled_student_id' => $studentId,
    'published' => 'Published',
]);
$exams = $statement->fetchAll();

ui_page_start('Examinations', 'Student', 'exams');
?>
<section class="page-heading">
    <div><h2>Available examinations</h2><p>Start an examination for a subject you joined.</p></div>
</section>
<section class="exam-grid">
    <?php foreach ($exams as $exam): ?>
        <article class="exam-card">
            <span class="badge"><?php echo ui_escape($exam['subject_name']); ?></span>
            <h3><?php echo ui_escape($exam['title']); ?></h3>
            <p><?php echo ui_escape($exam['description'] ?: 'Complete the examination before the scheduled session closes.'); ?></p>
            <div class="exam-meta">
                <span class="badge"><?php echo ui_escape($exam['exam_date']); ?></span>
                <span class="badge"><?php echo ui_escape($exam['shift']); ?></span>
                <span class="badge"><?php echo (int) $exam['duration_minutes']; ?> min</span>
                <span class="badge"><?php echo (int) $exam['question_count']; ?> questions</span>
            </div>
            <?php if ($exam['attempt_status'] === 'Submitted'): ?>
                <a class="button-secondary" href="results.php">View result</a>
            <?php elseif ($exam['attempt_status'] === 'In Progress'): ?>
                <a class="button" href="take_exam.php?exam_id=<?php echo (int) $exam['id']; ?>">Continue exam</a>
            <?php else: ?>
                <a class="button" href="take_exam.php?exam_id=<?php echo (int) $exam['id']; ?>">Start exam</a>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    <?php if (!$exams): ?><div class="panel empty-state">No published examinations are available for your subjects.</div><?php endif; ?>
</section>
<?php ui_page_end(); ?>
