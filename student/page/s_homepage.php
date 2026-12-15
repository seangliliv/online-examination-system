<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Student');

$studentId = (int) $_SESSION['id'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join_subject'])) {
    $accessCode = strtoupper(trim((string) ($_POST['access_code'] ?? '')));
    $statement = $conn->prepare('SELECT id FROM subjects WHERE access_code = :access_code');
    $statement->execute(['access_code' => $accessCode]);
    $subject = $statement->fetch();

    if (!$subject) {
        $error = 'The access code does not match an available subject.';
    } else {
        $statement = $conn->prepare(
            'INSERT INTO subject_enrollments (subject_id, student_id)
             VALUES (:subject_id, :student_id)
             ON CONFLICT (subject_id, student_id) DO NOTHING'
        );
        $statement->execute(['subject_id' => (int) $subject['id'], 'student_id' => $studentId]);
        $message = 'Subject joined successfully.';
    }
}

$statement = $conn->prepare('SELECT COUNT(*) FROM subject_enrollments WHERE student_id = :student_id');
$statement->execute(['student_id' => $studentId]);
$subjectCount = (int) $statement->fetchColumn();
$statement = $conn->prepare(
    'SELECT COUNT(*) FROM exams e JOIN subject_enrollments se ON se.subject_id = e.subject_id
     WHERE se.student_id = :student_id AND e.status = :status'
);
$statement->execute(['student_id' => $studentId, 'status' => 'Published']);
$examCount = (int) $statement->fetchColumn();
$statement = $conn->prepare('SELECT COUNT(*) FROM exam_attempts WHERE student_id = :student_id');
$statement->execute(['student_id' => $studentId]);
$attemptCount = (int) $statement->fetchColumn();
$statement = $conn->prepare(
    'SELECT COUNT(*) FROM exam_attempts WHERE student_id = :student_id AND status = :status'
);
$statement->execute(['student_id' => $studentId, 'status' => 'Submitted']);
$completedCount = (int) $statement->fetchColumn();

ui_page_start('Dashboard', 'Student', 'dashboard');
?>
<section class="page-heading">
    <div><h2>Student dashboard</h2><p>Join subjects, complete examinations, and track your results.</p></div>
</section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="stats-grid">
    <?php echo ui_stat_card('My subjects', $subjectCount, 'bx-book-open', 'blue'); ?>
    <?php echo ui_stat_card('Available exams', $examCount, 'bx-task', 'orange'); ?>
    <?php echo ui_stat_card('Attempts', $attemptCount, 'bx-edit-alt', 'green'); ?>
    <?php echo ui_stat_card('Completed', $completedCount, 'bx-check-circle', 'red'); ?>
</section>
<section class="panel">
    <div class="panel-header">
        <div><h3>Join a subject</h3><p>Enter the access code provided by your teacher.</p></div>
    </div>
    <form method="post">
        <div class="form-grid">
            <div class="field full">
                <label for="access-code">Subject access code</label>
                <input id="access-code" name="access_code" maxlength="20" placeholder="Example: 4D8A2F" required>
            </div>
        </div>
        <div class="form-actions"><button class="button" name="join_subject" type="submit">Join subject</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Quick access</h3></div>
    <div class="exam-grid">
        <article class="exam-card"><span class="badge">Subjects</span><h3>My subjects</h3><p>Review subjects you have joined.</p><a class="button" href="subjects.php">View subjects</a></article>
        <article class="exam-card"><span class="badge">Exams</span><h3>Available examinations</h3><p>Start published examinations for your subjects.</p><a class="button" href="exams.php">View examinations</a></article>
        <article class="exam-card"><span class="badge">Results</span><h3>My results</h3><p>Review submitted scores and attempts.</p><a class="button" href="results.php">View results</a></article>
    </div>
</section>
<?php ui_page_end(); ?>
