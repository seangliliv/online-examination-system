<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_department'])) {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '') {
            $error = 'Department name is required.';
        } else {
            $statement = $conn->prepare('INSERT INTO departments (name, description) VALUES (:name, :description)');
            $statement->execute(['name' => $name, 'description' => $description ?: null]);
            $message = 'Department added successfully.';
        }
    } elseif (isset($_POST['delete_department'])) {
        $statement = $conn->prepare('DELETE FROM departments WHERE id = :id');
        $statement->execute(['id' => (int) $_POST['department_id']]);
        $message = 'Department deleted successfully.';
    }
}

$departments = $conn->query(
    'SELECT d.*, (SELECT COUNT(*) FROM majors m WHERE m.department_id = d.id) AS major_count
     FROM departments d ORDER BY d.name'
)->fetchAll();

ui_page_start('Departments', 'Admin', 'departments');
?>
<section class="page-heading">
    <div><h2>Departments</h2><p>Create and manage academic departments.</p></div>
</section>
<?php if ($message !== '') echo ui_alert($message); ?>
<?php if ($error !== '') echo ui_alert($error, 'error'); ?>
<section class="panel">
    <div class="panel-header"><h3>Add department</h3></div>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label for="department-name">Department name</label>
                <input id="department-name" name="name" maxlength="100" required>
            </div>
            <div class="field">
                <label for="department-description">Description</label>
                <input id="department-description" name="description">
            </div>
        </div>
        <div class="form-actions"><button class="button" name="add_department" type="submit">Add department</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header"><h3>Department list</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Description</th><th>Majors</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($departments as $department): ?>
                <tr>
                    <td><strong><?php echo ui_escape($department['name']); ?></strong></td>
                    <td><?php echo ui_escape($department['description'] ?? '-'); ?></td>
                    <td><span class="badge"><?php echo (int) $department['major_count']; ?></span></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this department and all linked records?');">
                            <input type="hidden" name="department_id" value="<?php echo (int) $department['id']; ?>">
                            <button class="button-danger" name="delete_department" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$departments): ?><tr><td colspan="4"><div class="empty-state">No departments have been added.</div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php ui_page_end(); ?>
