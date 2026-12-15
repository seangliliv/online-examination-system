<?php
require_once __DIR__ . '/../../db/connection.php';
require_once __DIR__ . '/../../config/ui.php';
require_role('Admin');

$counts = [
    'Students' => (int) $conn->query("SELECT COUNT(*) FROM tbl_register WHERE type = 'Student'")->fetchColumn(),
    'Teachers' => (int) $conn->query("SELECT COUNT(*) FROM tbl_register WHERE type = 'Teacher'")->fetchColumn(),
    'Subjects' => (int) $conn->query('SELECT COUNT(*) FROM subjects')->fetchColumn(),
    'Exams' => (int) $conn->query('SELECT COUNT(*) FROM exams')->fetchColumn(),
];

ui_page_start('Dashboard', 'Admin', 'dashboard');
?>
<section class="page-heading">
    <div>
        <h2>Administration overview</h2>
        <p>Monitor users, academic structure, subjects, and examinations.</p>
    </div>
</section>

<section class="stats-grid">
    <?php echo ui_stat_card('Students', $counts['Students'], 'bx-user', 'blue'); ?>
    <?php echo ui_stat_card('Teachers', $counts['Teachers'], 'bx-chalkboard', 'green'); ?>
    <?php echo ui_stat_card('Subjects', $counts['Subjects'], 'bx-book-open', 'orange'); ?>
    <?php echo ui_stat_card('Examinations', $counts['Exams'], 'bx-task', 'red'); ?>
</section>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3>Academic structure</h3>
            <p>Manage the hierarchy used by teachers and students.</p>
        </div>
    </div>
    <div class="exam-grid">
        <article class="exam-card">
            <span class="badge">Management</span>
            <h3>Departments</h3>
            <p>Create faculties and organize majors under them.</p>
            <a class="button" href="departments.php">Manage departments</a>
        </article>
        <article class="exam-card">
            <span class="badge">Management</span>
            <h3>Majors</h3>
            <p>Configure academic majors for each department.</p>
            <a class="button" href="majors.php">Manage majors</a>
        </article>
        <article class="exam-card">
            <span class="badge">Management</span>
            <h3>Subjects</h3>
            <p>Define subjects and issue access codes for students.</p>
            <a class="button" href="subjects.php">Manage subjects</a>
        </article>
    </div>
</section>
<?php ui_page_end(); ?>
