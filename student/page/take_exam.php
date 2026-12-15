<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Student');

$studentId = (int) $_SESSION['id'];
$examId = (int) ($_GET['exam_id'] ?? 0);
$statement = $conn->prepare(
    'SELECT e.*, s.name AS subject_name
     FROM exams e
     JOIN subjects s ON s.id = e.subject_id
     JOIN subject_enrollments se ON se.subject_id = e.subject_id
     WHERE e.id = :exam_id AND se.student_id = :student_id AND e.status = :status'
);
$statement->execute(['exam_id' => $examId, 'student_id' => $studentId, 'status' => 'Published']);
$exam = $statement->fetch();

if (!$exam) {
    http_response_code(404);
    exit('Examination not found or unavailable.');
}

$statement = $conn->prepare(
    'SELECT * FROM exam_attempts WHERE exam_id = :exam_id AND student_id = :student_id'
);
$statement->execute(['exam_id' => $examId, 'student_id' => $studentId]);
$attempt = $statement->fetch();

if ($attempt && $attempt['status'] === 'Submitted') {
    header('Location: results.php');
    exit;
}

if (!$attempt) {
    $statement = $conn->prepare(
        'INSERT INTO exam_attempts (exam_id, student_id) VALUES (:exam_id, :student_id) RETURNING *'
    );
    $statement->execute(['exam_id' => $examId, 'student_id' => $studentId]);
    $attempt = $statement->fetch();
}

$statement = $conn->prepare('SELECT * FROM exam_questions WHERE exam_id = :exam_id ORDER BY id');
$statement->execute(['exam_id' => $examId]);
$questions = $statement->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_exam'])) {
    $answers = $_POST['answers'] ?? [];
    $score = 0;
    $maxScore = 0;

    $conn->beginTransaction();
    try {
        foreach ($questions as $question) {
            $answer = trim((string) ($answers[$question['id']] ?? ''));
            $maxScore += (int) $question['score'];
            $isCorrect = strcasecmp($answer, (string) $question['correct_answer']) === 0;
            $points = $isCorrect ? (int) $question['score'] : 0;
            $score += $points;

            $statement = $conn->prepare(
                'INSERT INTO exam_answers (attempt_id, question_id, answer, is_correct, points)
                 VALUES (:attempt_id, :question_id, :answer, :is_correct, :points)
                 ON CONFLICT (attempt_id, question_id)
                 DO UPDATE SET answer = EXCLUDED.answer, is_correct = EXCLUDED.is_correct, points = EXCLUDED.points'
            );
            $statement->execute([
                'attempt_id' => (int) $attempt['id'],
                'question_id' => (int) $question['id'],
                'answer' => $answer,
                'is_correct' => $isCorrect,
                'points' => $points,
            ]);
        }

        $statement = $conn->prepare(
            'UPDATE exam_attempts SET submitted_at = CURRENT_TIMESTAMP, score = :score,
                    max_score = :max_score, status = :status WHERE id = :id'
        );
        $statement->execute([
            'score' => $score,
            'max_score' => $maxScore,
            'status' => 'Submitted',
            'id' => (int) $attempt['id'],
        ]);
        $conn->commit();
    } catch (Throwable $exception) {
        $conn->rollBack();
        throw $exception;
    }

    header('Location: results.php');
    exit;
}

ui_page_start('Take examination', 'Student', 'exams');
?>
<section class="page-heading">
    <div><h2><?php echo ui_escape($exam['title']); ?></h2><p><?php echo ui_escape($exam['subject_name']); ?> · <?php echo (int) $exam['duration_minutes']; ?> minutes</p></div>
    <a class="button-secondary" href="exams.php">Exit examination</a>
</section>
<?php if (!$questions): ?>
    <section class="panel empty-state">This examination does not have any questions yet.</section>
<?php else: ?>
    <form method="post">
        <?php foreach ($questions as $index => $question): ?>
            <section class="question-card">
                <h3><?php echo $index + 1; ?>. <?php echo ui_escape($question['question_text']); ?></h3>
                <span class="badge"><?php echo (int) $question['score']; ?> points</span>
                <?php if ($question['question_type'] === 'Short Answer'): ?>
                    <div class="field" style="margin-top:14px">
                        <label for="answer-<?php echo (int) $question['id']; ?>">Your answer</label>
                        <input id="answer-<?php echo (int) $question['id']; ?>" name="answers[<?php echo (int) $question['id']; ?>]" required>
                    </div>
                <?php else: ?>
                    <div class="answer-options" style="margin-top:14px">
                        <?php foreach (json_decode((string) $question['options'], true) ?: [] as $option): ?>
                            <label class="answer-option">
                                <input type="radio" name="answers[<?php echo (int) $question['id']; ?>]" value="<?php echo ui_escape($option); ?>" required>
                                <span><?php echo ui_escape($option); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
        <div class="form-actions"><button class="button" name="submit_exam" type="submit">Submit examination</button></div>
    </form>
<?php endif; ?>
<?php ui_page_end(); ?>
