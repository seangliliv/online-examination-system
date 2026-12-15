<?php
require_once __DIR__ . '/../db/connection.php';

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? strtolower(trim($_POST['email'])) : '';
    $password = isset($_POST['pwd']) && is_string($_POST['pwd']) ? $_POST['pwd'] : '';
    $confirmPassword = isset($_POST['con_pwd']) && is_string($_POST['con_pwd']) ? $_POST['con_pwd'] : '';
    $type = isset($_POST['type']) && is_string($_POST['type']) ? $_POST['type'] : '';
    $idCard = isset($_POST['id_card']) && is_string($_POST['id_card']) ? trim($_POST['id_card']) : '';
    $phone = isset($_POST['phone']) && is_string($_POST['phone']) ? trim($_POST['phone']) : '';
    $gender = isset($_POST['gender']) && is_string($_POST['gender']) ? $_POST['gender'] : '';
    $dateOfBirth = isset($_POST['date_of_birth']) && is_string($_POST['date_of_birth']) ? $_POST['date_of_birth'] : '';
    $placeOfBirth = isset($_POST['place_of_birth']) && is_string($_POST['place_of_birth']) ? trim($_POST['place_of_birth']) : '';

    if ($name === '' || strlen($name) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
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
            $statement = $conn->prepare(
                'INSERT INTO tbl_register
                    (name, email, pwd, type, id_card, phone, gender, date_of_birth, place_of_birth)
                 VALUES
                    (:name, :email, :password, :type, :id_card, :phone, :gender, :date_of_birth, :place_of_birth)'
            );
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'type' => $type,
                'id_card' => $idCard ?: null,
                'phone' => $phone ?: null,
                'gender' => $gender ?: null,
                'date_of_birth' => $dateOfBirth ?: null,
                'place_of_birth' => $placeOfBirth ?: null,
            ]);

            session_regenerate_id(true);
            $_SESSION['id'] = (int) $conn->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['type'] = $type;
            header('Location: ' . ($type === 'Teacher' ? '../teacher/page/t_homepage.php' : '../student/page/s_homepage.php'));
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | Online Examination</title>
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
            <h2>Create your account and start learning.</h2>
            <p>Join as a teacher or student and access the complete examination workspace.</p>
        </div>
    </section>
    <section class="auth-card-wrap">
        <div class="auth-card">
            <h1>Create account</h1>
            <p>Complete your profile to get started.</p>
            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-error" role="alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" maxlength="50" autocomplete="name" required>
                    </div>
                    <div class="field">
                        <label for="id-card">ID card</label>
                        <input id="id-card" name="id_card" maxlength="50">
                    </div>
                    <div class="field full">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" maxlength="100" autocomplete="email" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone number</label>
                        <input id="phone" name="phone" maxlength="30" autocomplete="tel">
                    </div>
                    <div class="field">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Prefer not to say</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="date-of-birth">Date of birth</label>
                        <input id="date-of-birth" name="date_of_birth" type="date">
                    </div>
                    <div class="field">
                        <label for="place-of-birth">Place of birth</label>
                        <input id="place-of-birth" name="place_of_birth" maxlength="100">
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" name="pwd" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <div class="field">
                        <label for="confirm-password">Confirm password</label>
                        <input id="confirm-password" name="con_pwd" type="password" minlength="12" maxlength="72" autocomplete="new-password" required>
                    </div>
                    <div class="field full">
                        <label for="role">Account type</label>
                        <select id="role" name="type" required>
                            <option value="">Select account type</option>
                            <option value="Student">Student</option>
                            <option value="Teacher">Teacher</option>
                        </select>
                    </div>
                </div>
                <button class="button" name="signup" type="submit">Create account</button>
            </form>
            <div class="auth-links">
                <a href="loginform.php">Already have an account?</a>
                <a href="../">Back to home</a>
            </div>
        </div>
    </section>
</main>
</body>
</html>
