<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Examination System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Assets/Style/app.css">
</head>
<body class="landing-page">
    <nav class="landing-nav">
        <a class="portal-brand" href="./"><span class="brand-mark">OE</span><span>Online Examination</span></a>
        <div class="landing-links">
            <a href="../login/loginform.php">Sign in</a>
            <a href="../login/signup.php">Create account</a>
        </div>
    </nav>

    <main>
        <section class="landing-hero">
            <div>
                <p class="eyebrow">Modern examination management</p>
                <h1>Assess knowledge with <span>confidence.</span></h1>
                <p>One focused workspace for administrators, teachers, and students to manage academic structure, create examinations, submit answers, and review results.</p>
                <div class="landing-actions">
                    <a class="button" href="../login/signup.php">Get started</a>
                    <a class="button-secondary" href="../login/loginform.php">Open portal</a>
                </div>
            </div>
            <div class="landing-preview" aria-hidden="true">
                <div class="preview-top"><span></span><span></span><span></span></div>
                <div class="preview-row">
                    <div class="preview-card"><strong>24</strong>Active students</div>
                    <div class="preview-card"><strong>8</strong>Published exams</div>
                </div>
                <div class="preview-chart"></div>
            </div>
        </section>

        <section class="landing-features">
            <article class="landing-feature">
                <span class="badge">Administration</span>
                <h2>Academic structure</h2>
                <p>Organize departments, majors, subjects, teachers, and students from one dashboard.</p>
            </article>
            <article class="landing-feature">
                <span class="badge">Teaching</span>
                <h2>Flexible exams</h2>
                <p>Create scheduled examinations with true/false, multiple-choice, and short-answer questions.</p>
            </article>
            <article class="landing-feature">
                <span class="badge">Learning</span>
                <h2>Instant results</h2>
                <p>Join subjects with access codes, submit attempts, and review scores immediately.</p>
            </article>
        </section>
    </main>
</body>
</html>
