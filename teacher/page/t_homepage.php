<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$teacherId = (int) $_SESSION['id'];
$stats = [];
$statement = $conn->prepare('SELECT COUNT(*) FROM exams WHERE teacher_id = :id');
$statement->execute(['id' => $teacherId]);
$stats['Examinations'] = (int) $statement->fetchColumn();
$statement = $conn->prepare(
    'SELECT COUNT(*) FROM exam_questions q JOIN exams e ON e.id = q.exam_id WHERE e.teacher_id = :id'
);
$statement->execute(['id' => $teacherId]);
$stats['Questions'] = (int) $statement->fetchColumn();
$statement = $conn->prepare(
    'SELECT COUNT(*) FROM exam_attempts a JOIN exams e ON e.id = a.exam_id WHERE e.teacher_id = :id'
);
$statement->execute(['id' => $teacherId]);
$stats['Attempts'] = (int) $statement->fetchColumn();
$stats['Students'] = (int) $conn->query("SELECT COUNT(*) FROM tbl_register WHERE type = 'Student'")->fetchColumn();

ui_page_start('Dashboard', 'Teacher', 'dashboard');
?>
<section class="page-heading">
    <div><h2>Teacher dashboard</h2><p>Create examinations, author questions, and review student progress.</p></div>
    <a class="button" href="exam.php">Create examination</a>
</section>
<section class="stats-grid">
    <?php echo ui_stat_card('Examinations', $stats['Examinations'], 'bx-task', 'blue'); ?>
    <?php echo ui_stat_card('Questions', $stats['Questions'], 'bx-question-mark', 'orange'); ?>
    <?php echo ui_stat_card('Attempts', $stats['Attempts'], 'bx-edit-alt', 'green'); ?>
    <?php echo ui_stat_card('Students', $stats['Students'], 'bx-group', 'red'); ?>
</section>
<section class="panel">
    <div class="panel-header"><h3>Teaching workflow</h3></div>
    <div class="exam-grid">
        <article class="exam-card"><span class="badge">1</span><h3>Review subjects</h3><p>View subjects available for your examinations.</p><a class="button" href="subjects.php">View subjects</a></article>
        <article class="exam-card"><span class="badge">2</span><h3>Schedule an exam</h3><p>Set department, major, subject, date, shift, and duration.</p><a class="button" href="exam.php">Manage exams</a></article>
        <article class="exam-card"><span class="badge">3</span><h3>Build questions</h3><p>Add true/false, multiple-choice, and short-answer questions.</p><a class="button" href="exam.php">Add questions</a></article>
    </div>
</section>
<?php ui_page_end(); ?>
