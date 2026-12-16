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
                <svg class="exam-illustration" viewBox="0 0 640 520" role="presentation" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="window" x1="0" y1="0" x2="1" y2="1">
                            <stop stop-color="#fff" />
                            <stop offset="1" stop-color="#f3f5ff" />
                        </linearGradient>
                        <linearGradient id="accent" x1="0" y1="0" x2="1" y2="1">
                            <stop stop-color="#8b7bff" />
                            <stop offset="1" stop-color="#5b5cf0" />
                        </linearGradient>
                        <filter id="shadow" x="-30%" y="-30%" width="160%" height="170%">
                            <feDropShadow dx="0" dy="18" stdDeviation="18" flood-color="#080d24" flood-opacity=".28" />
                        </filter>
                    </defs>

                    <circle cx="330" cy="254" r="220" fill="#6d67ff" opacity=".12" />
                    <circle class="illustration-orbit" cx="330" cy="254" r="188" fill="none" stroke="#a5a4ff" stroke-opacity=".22" stroke-dasharray="3 11" />

                    <g filter="url(#shadow)">
                        <rect x="104" y="80" width="428" height="336" rx="22" fill="url(#window)" />
                        <path d="M126 80h384a22 22 0 0 1 22 22v31H104v-31a22 22 0 0 1 22-22Z" fill="#f8f9ff" />
                        <circle cx="129" cy="108" r="5" fill="#ff8b8b" />
                        <circle cx="147" cy="108" r="5" fill="#ffc76d" />
                        <circle cx="165" cy="108" r="5" fill="#67d5a5" />
                        <rect x="191" y="101" width="139" height="13" rx="6.5" fill="#e8eaf5" />

                        <rect x="126" y="155" width="105" height="239" rx="12" fill="#f0f1ff" />
                        <rect x="145" y="175" width="66" height="10" rx="5" fill="#d0d2f3" />
                        <rect x="145" y="207" width="68" height="31" rx="9" fill="#dedfff" />
                        <rect x="155" y="217" width="10" height="10" rx="3" fill="#7068ed" />
                        <rect x="173" y="218" width="30" height="8" rx="4" fill="#7773c9" />
                        <rect x="155" y="257" width="13" height="13" rx="4" fill="#c6c8e8" />
                        <rect x="177" y="260" width="31" height="7" rx="3.5" fill="#c6c8e8" />
                        <rect x="155" y="291" width="13" height="13" rx="4" fill="#c6c8e8" />
                        <rect x="177" y="294" width="25" height="7" rx="3.5" fill="#c6c8e8" />
                        <circle cx="165" cy="357" r="16" fill="#d9d4ff" />
                        <path d="M158 358h14m-7-7v14" stroke="#6b63e8" stroke-width="2.5" stroke-linecap="round" />

                        <text x="255" y="176" fill="#202746" font-family="Arial, sans-serif" font-size="16" font-weight="700">Biology · Final exam</text>
                        <text x="255" y="197" fill="#9299b4" font-family="Arial, sans-serif" font-size="10">QUESTION 04 OF 20</text>
                        <rect x="255" y="211" width="239" height="7" rx="3.5" fill="#e9eaf4" />
                        <rect class="exam-progress" x="255" y="211" width="124" height="7" rx="3.5" fill="url(#accent)" />

                        <text x="255" y="252" fill="#303752" font-family="Arial, sans-serif" font-size="12" font-weight="600">Which part of the cell produces energy?</text>
                        <rect x="255" y="269" width="239" height="31" rx="8" fill="#f5f6fb" />
                        <circle cx="273" cy="284.5" r="6" fill="none" stroke="#c4c8d8" stroke-width="1.5" />
                        <text x="288" y="288" fill="#7e849e" font-family="Arial, sans-serif" font-size="10">Nucleus</text>
                        <rect x="255" y="307" width="239" height="31" rx="8" fill="#eeedff" stroke="#aaa5ff" />
                        <circle cx="273" cy="322.5" r="6" fill="#7068ed" />
                        <path d="m270 322 2 2 4-4" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <text x="288" y="326" fill="#5048b8" font-family="Arial, sans-serif" font-size="10" font-weight="700">Mitochondria</text>
                        <rect x="255" y="345" width="239" height="31" rx="8" fill="#f5f6fb" />
                        <circle cx="273" cy="360.5" r="6" fill="none" stroke="#c4c8d8" stroke-width="1.5" />
                        <text x="288" y="364" fill="#7e849e" font-family="Arial, sans-serif" font-size="10">Ribosome</text>
                    </g>

                    <g class="float-card float-card-timer" filter="url(#shadow)">
                        <rect x="42" y="179" width="134" height="68" rx="15" fill="#fff" />
                        <circle cx="66" cy="213" r="14" fill="#f0efff" />
                        <path d="M66 204v9l6 4" fill="none" stroke="#6962e8" stroke-width="2" stroke-linecap="round" />
                        <text x="88" y="209" fill="#969bb1" font-family="Arial, sans-serif" font-size="9" font-weight="700">TIME LEFT</text>
                        <text x="88" y="228" fill="#29304c" font-family="Arial, sans-serif" font-size="15" font-weight="700">18:42</text>
                    </g>

                    <g class="float-card float-card-score" filter="url(#shadow)">
                        <rect x="421" y="344" width="174" height="82" rx="16" fill="#fff" />
                        <circle cx="449" cy="385" r="17" fill="#e5fbf1" />
                        <path d="m441 385 5 5 10-11" fill="none" stroke="#25b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                        <text x="477" y="379" fill="#858ba3" font-family="Arial, sans-serif" font-size="9" font-weight="700">ANSWER SAVED</text>
                        <text x="477" y="398" fill="#26304a" font-family="Arial, sans-serif" font-size="12" font-weight="700">Looking good!</text>
                        <circle class="saved-pulse" cx="568" cy="364" r="4" fill="#25b981" />
                    </g>

                    <g class="float-card float-card-live">
                        <rect x="450" y="119" width="119" height="35" rx="17.5" fill="#29264f" />
                        <circle class="live-pulse" cx="470" cy="136.5" r="5" fill="#69e0b0" />
                        <text x="483" y="140" fill="#fff" font-family="Arial, sans-serif" font-size="10" font-weight="700" letter-spacing=".8">EXAM LIVE</text>
                    </g>
                </svg>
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
