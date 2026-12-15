<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $name = trim((string) ($_POST['course_name'] ?? ''));
    $code = (int) ($_POST['course_code'] ?? 0);
    if ($name === '' || $code < 1) {
        $error = 'Course name and a valid numeric code are required.';
    } else {
        $statement = $conn->prepare('INSERT INTO tbl_addcourse (course_name, course_code) VALUES (:name, :code)');
        $statement->execute(['name' => $name, 'code' => $code]);
        $message = 'Course added successfully.';
    }
}

$courses = $conn->query('SELECT * FROM tbl_addcourse ORDER BY course_id DESC')->fetchAll();

ui_page_start('Legacy courses', 'Admin', 'subjects');
?>
<section class="page-heading">
    <div><h2>Course compatibility list</h2><p>Legacy course records remain available during migration.</p></div>
    <a class="button" href="subjects.php">Use subjects</a>
</section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Add legacy course</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field"><label for="course-name">Course name</label><input id="course-name" name="course_name" required></div>
            <div class="field"><label for="course-code">Course code</label><input id="course-code" name="course_code" type="number" min="1" required></div>
        </div>
        <div class="form-actions"><button class="button" name="add_course" type="submit">Add course</button></div>
    </form>
</section>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Created</th></tr></thead>
            <tbody>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?php echo (int) $course['course_id']; ?></td>
                    <td><strong><?php echo ui_escape($course['course_name']); ?></strong></td>
                    <td><?php echo (int) $course['course_code']; ?></td>
                    <td><?php echo ui_escape($course['course_time_create']); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$courses): ?><tr><td colspan="4"><div class="empty-state">No legacy courses exist.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
