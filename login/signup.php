<?php
require_once __DIR__ . '/../db/connection.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? strtolower(trim($_POST['email']))
        : '';
    $password = isset($_POST['pwd']) && is_string($_POST['pwd']) ? $_POST['pwd'] : '';
    $confirmPassword = isset($_POST['con_pwd']) && is_string($_POST['con_pwd'])
        ? $_POST['con_pwd']
        : '';
    $type = isset($_POST['type']) && is_string($_POST['type']) ? $_POST['type'] : '';

    if (
        $name === ''
        || strlen($name) > 50
        || strlen($email) > 100
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errorMessage = 'Enter a valid name and email address.';
    } elseif (strlen($password) < 12 || strlen($password) > 72) {
        $errorMessage = 'Use a password between 12 and 72 characters.';
    } elseif (!hash_equals($password, $confirmPassword)) {
        $errorMessage = 'The passwords do not match.';
    } elseif (!in_array($type, ['Teacher', 'Student'], true)) {
        $errorMessage = 'Choose a valid account type.';
    } else {
        $check = $conn->prepare('SELECT id FROM tbl_register WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $errorMessage = 'An account with that email already exists.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $conn->prepare(
                'INSERT INTO tbl_register (name, email, pwd, type) VALUES (:name, :email, :password, :type)'
            );
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash,
                'type' => $type,
            ]);

            session_regenerate_id(true);
            $_SESSION['id'] = (int) $conn->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['type'] = $type;

            $destination = $type === 'Teacher'
                ? '../teacher/page/t_homepage.php'
                : '../student/page/s_homepage.php';
            header('Location: ' . $destination);
            exit;
        }
    }
}
?>

<?php include __DIR__ . '/../Client/c_include/Header.php'; ?>
<?php include __DIR__ . '/../Client/c_include/menu.php'; ?>
<body>
    <div class="login-box" style="margin-top:200px">
        <p>Sign Up</p>
        <?php if ($errorMessage !== ''): ?>
            <p role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form action="signup.php" method="post">
            <div class="user-box">
                <input required maxlength="50" name="name" type="text" autocomplete="name">
                <label class="text-dark">Full Name</label>
            </div>
            <div class="user-box">
                <input required maxlength="100" name="email" type="email" autocomplete="email">
                <label class="text-dark">Email Address</label>
            </div>
            <div class="user-box">
                <input required minlength="12" maxlength="72" name="pwd" type="password" autocomplete="new-password">
                <label class="text-dark">Password (12-72 characters)</label>
            </div>
            <div class="user-box">
                <input required minlength="12" maxlength="72" name="con_pwd" type="password" autocomplete="new-password">
                <label class="text-dark">Confirm Password</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="type" id="teacher" type="radio" value="Teacher" required>
                <label class="form-check-label" for="teacher">Teacher</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" name="type" id="student" type="radio" value="Student" required>
                <label class="form-check-label" for="student">Student</label>
            </div>
            <button type="submit" name="signup" class="btn btn-primary">Sign up</button>
        </form>
        <h6>Already have an account? <a href="loginform.php" class="a2">Login!</a></h6>
    </div>
</body>
</html>
