<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_major'])) {
        $name = trim((string) ($_POST['name'] ?? ''));
        $departmentId = (int) ($_POST['department_id'] ?? 0);
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '' || $departmentId < 1) {
            $error = 'Select a department and enter a major name.';
        } else {
            $statement = $conn->prepare(
                'INSERT INTO majors (department_id, name, description) VALUES (:department_id, :name, :description)'
            );
            $statement->execute([
                'department_id' => $departmentId,
                'name' => $name,
                'description' => $description ?: null,
            ]);
            $message = 'Major added successfully.';
        }
    } elseif (isset($_POST['delete_major'])) {
        $statement = $conn->prepare('DELETE FROM majors WHERE id = :id');
        $statement->execute(['id' => (int) $_POST['major_id']]);
        $message = 'Major deleted successfully.';
    }
}

$departments = $conn->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$majors = $conn->query(
    'SELECT m.*, d.name AS department_name,
            (SELECT COUNT(*) FROM subjects s WHERE s.major_id = m.id) AS subject_count
     FROM majors m JOIN departments d ON d.id = m.department_id ORDER BY d.name, m.name'
)->fetchAll();

ui_page_start('Majors', 'Admin', 'majors');
?>
<section class="page-heading"><div><h2>Majors</h2><p>Organize majors inside departments.</p></div></section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Add major</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="department">Department</label>
                <select id="department" name="department_id" required>
                    <option value="">Select department</option>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?php echo (int) $department['id']; ?>"><?php echo ui_escape($department['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="major-name">Major name</label>
                <input id="major-name" name="name" maxlength="100" required>
            </div>
            <div class="field full">
                <label for="major-description">Description</label>
                <textarea id="major-description" name="description"></textarea>
            </div>
        </div>
        <div class="form-actions"><button class="button" name="add_major" type="submit">Add major</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Major list</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Major</th><th>Department</th><th>Subjects</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($majors as $major): ?>
                <tr>
                    <td><strong><?php echo ui_escape($major['name']); ?></strong></td>
                    <td><?php echo ui_escape($major['department_name']); ?></td>
                    <td><span class="badge"><?php echo (int) $major['subject_count']; ?></span></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this major and all linked records?');">
                            <input type="hidden" name="major_id" value="<?php echo (int) $major['id']; ?>">
                            <button class="button-danger" name="delete_major" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$majors): ?><tr><td colspan="4"><div class="empty-state">No majors have been added.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
