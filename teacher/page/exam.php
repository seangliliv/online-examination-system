<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Teacher');

$message = '';
$error = '';
$teacherId = (int) $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_exam'])) {
        $departmentId = (int) ($_POST['department_id'] ?? 0);
        $majorId = (int) ($_POST['major_id'] ?? 0);
        $subjectId = (int) ($_POST['subject_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $shift = (string) ($_POST['shift'] ?? '');
        $duration = (int) ($_POST['duration_minutes'] ?? 0);
        $examDate = (string) ($_POST['exam_date'] ?? '');
        $validShifts = ['Morning', 'Afternoon', 'Evening', 'Weekend'];

        if ($departmentId < 1 || $majorId < 1 || $subjectId < 1 || $title === '' || !in_array($shift, $validShifts, true) || $duration < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $examDate)) {
            $error = 'Complete every required examination field.';
        } else {
            $statement = $conn->prepare(
                'INSERT INTO exams
                    (department_id, major_id, subject_id, teacher_id, title, description, shift, duration_minutes, exam_date)
                 VALUES
                    (:department_id, :major_id, :subject_id, :teacher_id, :title, :description, :shift, :duration_minutes, :exam_date)'
            );
            $statement->execute([
                'department_id' => $departmentId,
                'major_id' => $majorId,
                'subject_id' => $subjectId,
                'teacher_id' => $teacherId,
                'title' => $title,
                'description' => $description ?: null,
                'shift' => $shift,
                'duration_minutes' => $duration,
                'exam_date' => $examDate,
            ]);
            $message = 'Examination created successfully.';
        }
    } elseif (isset($_POST['delete_exam'])) {
        $statement = $conn->prepare('DELETE FROM exams WHERE id = :id AND teacher_id = :teacher_id');
        $statement->execute(['id' => (int) $_POST['exam_id'], 'teacher_id' => $teacherId]);
        $message = 'Examination deleted successfully.';
    } elseif (isset($_POST['update_status'])) {
        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, ['Draft', 'Published', 'Closed'], true)) {
            $error = 'Select a valid examination status.';
        } else {
            $statement = $conn->prepare(
                'UPDATE exams SET status = :status WHERE id = :id AND teacher_id = :teacher_id'
            );
            $statement->execute([
                'status' => $status,
                'id' => (int) $_POST['exam_id'],
                'teacher_id' => $teacherId,
            ]);
            $message = 'Examination status updated.';
        }
    }
}

$departments = $conn->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$majors = $conn->query(
    'SELECT m.id, m.name, d.name AS department_name FROM majors m JOIN departments d ON d.id = m.department_id ORDER BY d.name, m.name'
)->fetchAll();
$subjects = $conn->query(
    'SELECT s.id, s.name, m.id AS major_id, m.name AS major_name FROM subjects s JOIN majors m ON m.id = s.major_id ORDER BY m.name, s.name'
)->fetchAll();
$exams = $conn->prepare(
    'SELECT e.*, d.name AS department_name, m.name AS major_name, s.name AS subject_name,
            (SELECT COUNT(*) FROM exam_questions q WHERE q.exam_id = e.id) AS question_count
     FROM exams e
     JOIN departments d ON d.id = e.department_id
     JOIN majors m ON m.id = e.major_id
     JOIN subjects s ON s.id = e.subject_id
     WHERE e.teacher_id = :teacher_id
     ORDER BY e.exam_date DESC, e.id DESC'
);
$exams->execute(['teacher_id' => $teacherId]);
$exams = $exams->fetchAll();

ui_page_start('Examinations', 'Teacher', 'exams');
?>
<section class="page-heading">
    <div><h2>Examination management</h2><p>Schedule examinations and manage their question sets.</p></div>
</section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Create examination</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="department">Department</label>
                <select id="department" name="department_id" required>
                    <option value="">Select department</option>
                    <?php foreach ($departments as $department): ?><option value="<?php echo (int) $department['id']; ?>"><?php echo ui_escape($department['name']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="major">Major</label>
                <select id="major" name="major_id" required>
                    <option value="">Select major</option>
                    <?php foreach ($majors as $major): ?><option value="<?php echo (int) $major['id']; ?>" data-department="<?php echo (int) $major['department_id']; ?>"><?php echo ui_escape($major['department_name'] . ' — ' . $major['name']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="subject">Subject</label>
                <select id="subject" name="subject_id" required>
                    <option value="">Select subject</option>
                    <?php foreach ($subjects as $subject): ?><option value="<?php echo (int) $subject['id']; ?>" data-major="<?php echo (int) $subject['major_id']; ?>"><?php echo ui_escape($subject['major_name'] . ' — ' . $subject['name']); ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="title">Examination title</label>
                <input id="title" name="title" maxlength="150" required>
            </div>
            <div class="field full">
                <label for="description">Description</label>
                <textarea id="description" name="description"></textarea>
            </div>
            <div class="field">
                <label for="exam-date">Exam date</label>
                <input id="exam-date" name="exam_date" type="date" required>
            </div>
            <div class="field">
                <label for="shift">Shift</label>
                <select id="shift" name="shift" required>
                    <option value="">Select shift</option>
                    <?php foreach (['Morning', 'Afternoon', 'Evening', 'Weekend'] as $shift): ?><option value="<?php echo $shift; ?>"><?php echo $shift; ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="duration">Duration (minutes)</label>
                <input id="duration" name="duration_minutes" type="number" min="1" required>
            </div>
        </div>
        <div class="form-actions"><button class="button" name="create_exam" type="submit">Create examination</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Examination list</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Subject</th><th>Date</th><th>Shift</th><th>Duration</th><th>Questions</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($exams as $exam): ?>
                <tr>
                    <td><strong><?php echo ui_escape($exam['title']); ?></strong><br><small><?php echo ui_escape($exam['department_name'] . ' / ' . $exam['major_name']); ?></small></td>
                    <td><?php echo ui_escape($exam['subject_name']); ?></td>
                    <td><?php echo ui_escape($exam['exam_date']); ?></td>
                    <td><?php echo ui_escape($exam['shift']); ?></td>
                    <td><?php echo (int) $exam['duration_minutes']; ?> min</td>
                    <td><span class="badge"><?php echo (int) $exam['question_count']; ?></span></td>
                    <td><span class="badge success"><?php echo ui_escape($exam['status']); ?></span></td>
                    <td>
                        <a class="button" href="questions.php?exam_id=<?php echo (int) $exam['id']; ?>">Questions</a>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="exam_id" value="<?php echo (int) $exam['id']; ?>">
                            <select name="status" aria-label="Examination status">
                                <?php foreach (['Draft', 'Published', 'Closed'] as $status): ?>
                                    <option value="<?php echo $status; ?>" <?php echo $exam['status'] === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="button-secondary" name="update_status" type="submit">Update</button>
                        </form>
                        <form method="post" style="display:inline" onsubmit="return confirm('Delete this examination?');">
                            <input type="hidden" name="exam_id" value="<?php echo (int) $exam['id']; ?>">
                            <button class="button-danger" name="delete_exam" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$exams): ?><tr><td colspan="8"><div class="empty-state">No examinations have been created.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
