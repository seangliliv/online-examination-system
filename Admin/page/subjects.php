<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_subject'])) {
        $name = trim((string) ($_POST['name'] ?? ''));
        $majorId = (int) ($_POST['major_id'] ?? 0);
        $accessCode = strtoupper(trim((string) ($_POST['access_code'] ?? '')));
        $description = trim((string) ($_POST['description'] ?? ''));
        $accessCode = $accessCode ?: strtoupper(bin2hex(random_bytes(3)));
        if ($name === '' || $majorId < 1) {
            $error = 'Select a major and enter a subject name.';
        } else {
            $statement = $conn->prepare(
                'INSERT INTO subjects (major_id, name, access_code, description)
                 VALUES (:major_id, :name, :access_code, :description)'
            );
            $statement->execute([
                'major_id' => $majorId,
                'name' => $name,
                'access_code' => $accessCode,
                'description' => $description ?: null,
            ]);
            $message = 'Subject added successfully.';
        }
    } elseif (isset($_POST['delete_subject'])) {
        $statement = $conn->prepare('DELETE FROM subjects WHERE id = :id');
        $statement->execute(['id' => (int) $_POST['subject_id']]);
        $message = 'Subject deleted successfully.';
    }
}

$majors = $conn->query(
    'SELECT m.id, m.name, d.name AS department_name
     FROM majors m JOIN departments d ON d.id = m.department_id ORDER BY d.name, m.name'
)->fetchAll();
$subjects = $conn->query(
    'SELECT s.*, m.name AS major_name, d.name AS department_name
     FROM subjects s
     JOIN majors m ON m.id = s.major_id
     JOIN departments d ON d.id = m.department_id
     ORDER BY d.name, m.name, s.name'
)->fetchAll();

ui_page_start('Subjects', 'Admin', 'subjects');
?>
<section class="page-heading"><div><h2>Subjects</h2><p>Manage subjects and student access codes.</p></div></section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Add subject</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="major">Major</label>
                <select id="major" name="major_id" required>
                    <option value="">Select major</option>
                    <?php foreach ($majors as $major): ?>
                        <option value="<?php echo (int) $major['id']; ?>">
                            <?php echo ui_escape($major['department_name'] . ' — ' . $major['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="subject-name">Subject name</label>
                <input id="subject-name" name="name" maxlength="100" required>
            </div>
            <div class="field">
                <label for="access-code">Access code</label>
                <input id="access-code" name="access_code" maxlength="20" placeholder="Generated automatically when blank">
            </div>
            <div class="field">
                <label for="subject-description">Description</label>
                <input id="subject-description" name="description">
            </div>
        </div>
        <div class="form-actions"><button class="button" name="add_subject" type="submit">Add subject</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Subject list</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Subject</th><th>Major</th><th>Department</th><th>Access code</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($subjects as $subject): ?>
                <tr>
                    <td><strong><?php echo ui_escape($subject['name']); ?></strong></td>
                    <td><?php echo ui_escape($subject['major_name']); ?></td>
                    <td><?php echo ui_escape($subject['department_name']); ?></td>
                    <td><span class="badge"><?php echo ui_escape($subject['access_code']); ?></span></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this subject and all linked records?');">
                            <input type="hidden" name="subject_id" value="<?php echo (int) $subject['id']; ?>">
                            <button class="button-danger" name="delete_subject" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$subjects): ?><tr><td colspan="5"><div class="empty-state">No subjects have been added.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
