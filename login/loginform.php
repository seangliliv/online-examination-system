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
            session_regenerate_id(true);
            $_SESSION['id'] = (int) $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['type'] = $user['type'];

            $destination = match ($user['type']) {
                'Admin' => '../Admin/page/dashboard.php',
                'Teacher' => '../teacher/page/t_homepage.php',
                default => '../student/page/s_homepage.php',
            };
            header('Location: ' . $destination);
            exit;
        }
    }

    $errorMessage = 'Incorrect email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | Online Examination</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/Style/app.css">
</head>
<body>
<main class="auth-page">
    <section class="auth-visual">
        <a class="portal-brand" href="../"><span class="brand-mark">OE</span><span>Online Examination</span></a>
        <div>
            <h2>Assess knowledge. Track progress. Improve outcomes.</h2>
            <p>A modern examination workspace for administrators, teachers, and students.</p>
        </div>
    </section>
    <section class="auth-card-wrap">
        <div class="auth-card">
            <h1>Welcome back</h1>
            <p>Sign in to continue to your examination portal.</p>
            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="pwd" type="password" autocomplete="current-password" required>
                </div>
                <button class="button" name="loginbtn" type="submit">Sign in</button>
            </form>
            <div class="auth-links">
                <a href="signup.php">Create an account</a>
                <a href="../">Back to home</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
