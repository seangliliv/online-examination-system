<?php
require_once __DIR__ . '/../db/connection.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['loginbtn'])) {
    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? strtolower(trim($_POST['email']))
        : '';
    $password = isset($_POST['pwd']) && is_string($_POST['pwd']) ? $_POST['pwd'] : '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
        $statement = $conn->prepare(
            'SELECT id, name, email, pwd, type FROM tbl_register WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['pwd'])) {
            $id = (int) $user['id'];
            $name = $user['name'];
            $storedEmail = $user['email'];
            $type = $user['type'];

            session_regenerate_id(true);
            $_SESSION['id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $storedEmail;
            $_SESSION['type'] = $type;

            if ($type === 'Admin') {
                header('Location: ../Admin/page/dashboard.php');
            } elseif ($type === 'Teacher') {
                header('Location: ../teacher/page/t_homepage.php');
            } else {
                header('Location: ../student/page/s_homepage.php');
            }
            exit;
        }

    }

    $errorMessage = 'Incorrect email or password.';
}
?>

<?php include __DIR__ . '/../Client/c_include/Header.php'; ?>
<body>
    <div class="login-box" style="margin-top:150px">
        <h1 class="text-center">Login</h1>
        <?php if ($errorMessage !== ''): ?>
            <p role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form action="loginform.php" method="post">
            <div class="user-box">
                <input required name="email" type="email" autocomplete="email">
                <label class="text-dark">Email</label>
            </div>
            <div class="user-box">
                <input required name="pwd" type="password" autocomplete="current-password">
                <label class="text-dark">Password</label>
            </div>
            <button name="loginbtn" type="submit" class="btn btn-primary px-5">Login</button>
        </form>
        <h3>Don't have an account? <a class="a2" href="signup.php">Sign up!</a></h3>
    </div>
</body>
</html>
