<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$teacherId = (int) $_SESSION['id'];
$examId = (int) ($_GET['exam_id'] ?? 0);
$statement = $conn->prepare(
    'SELECT e.*, s.name AS subject_name FROM exams e JOIN subjects s ON s.id = e.subject_id
     WHERE e.id = :exam_id AND e.teacher_id = :teacher_id'
);
$statement->execute(['exam_id' => $examId, 'teacher_id' => $teacherId]);
$exam = $statement->fetch();

if (!$exam) {
    http_response_code(404);
    exit('Examination not found.');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $type = (string) ($_POST['question_type'] ?? '');
    $text = trim((string) ($_POST['question_text'] ?? ''));
    $score = (int) ($_POST['score'] ?? 0);
    $correctAnswer = trim((string) ($_POST['correct_answer'] ?? ''));
    $options = [];

    if ($type === 'Multiple Choice') {
        $options = array_values(array_filter(array_map('trim', explode("\n", (string) ($_POST['options'] ?? ''))), 'strlen'));
        if (count($options) < 2 || !in_array($correctAnswer, $options, true)) {
            $error = 'Multiple-choice questions require at least two options and a matching correct answer.';
        }
    } elseif ($type === 'True/False') {
        $options = ['True', 'False'];
        if (!in_array($correctAnswer, $options, true)) {
            $error = 'Select True or False as the correct answer.';
        }
    } elseif ($type !== 'Short Answer') {
        $error = 'Select a valid question type.';
    }

    if ($error === '' && ($text === '' || $score < 1 || $correctAnswer === '')) {
        $error = 'Enter the question, answer, and a positive score.';
    }

    if ($error === '') {
        $statement = $conn->prepare(
            'INSERT INTO exam_questions (exam_id, question_type, question_text, options, correct_answer, score)
             VALUES (:exam_id, :question_type, :question_text, :options, :correct_answer, :score)'
        );
        $statement->execute([
            'exam_id' => $examId,
            'question_type' => $type,
            'question_text' => $text,
            'options' => json_encode($options, JSON_THROW_ON_ERROR),
            'correct_answer' => $correctAnswer,
            'score' => $score,
        ]);
        $message = 'Question added successfully.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_question'])) {
    $statement = $conn->prepare('DELETE FROM exam_questions WHERE id = :id AND exam_id = :exam_id');
    $statement->execute(['id' => (int) $_POST['question_id'], 'exam_id' => $examId]);
    $message = 'Question deleted successfully.';
}

$questions = $conn->prepare('SELECT * FROM exam_questions WHERE exam_id = :exam_id ORDER BY id');
$questions->execute(['exam_id' => $examId]);
$questions = $questions->fetchAll();

ui_page_start('Question manager', 'Teacher', 'exams');
?>
<section class="page-heading">
    <div><h2><?php echo ui_escape($exam['title']); ?></h2><p><?php echo ui_escape($exam['subject_name']); ?> · Question manager</p></div>
    <a class="button-secondary" href="exam.php">Back to examinations</a>
</section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Add question</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="question-type">Question type</label>
                <select id="question-type" name="question_type" required>
                    <option value="">Select type</option>
                    <option>True/False</option>
                    <option>Multiple Choice</option>
                    <option>Short Answer</option>
                </select>
            </div>
            <div class="field"><label for="score">Score</label><input id="score" name="score" type="number" min="1" required></div>
            <div class="field full"><label for="question-text">Question</label><textarea id="question-text" name="question_text" required></textarea></div>
            <div class="field full"><label for="options">Multiple-choice options (one per line)</label><textarea id="options" name="options" placeholder="Option A&#10;Option B&#10;Option C&#10;Option D"></textarea></div>
            <div class="field full"><label for="correct-answer">Correct answer</label><input id="correct-answer" name="correct_answer" required></div>
        </div>
        <div class="form-actions"><button class="button" name="add_question" type="submit">Add question</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Question list</h3><span class="badge"><?php echo count($questions); ?> questions</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Question</th><th>Type</th><th>Answer</th><th>Score</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($questions as $index => $question): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><strong><?php echo ui_escape($question['question_text']); ?></strong></td>
                    <td><span class="badge"><?php echo ui_escape($question['question_type']); ?></span></td>
                    <td><?php echo ui_escape($question['correct_answer']); ?></td>
                    <td><?php echo (int) $question['score']; ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this question?');">
                            <input type="hidden" name="question_id" value="<?php echo (int) $question['id']; ?>">
                            <button class="button-danger" name="delete_question" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$questions): ?><tr><td colspan="6"><div class="empty-state">No questions have been added.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
