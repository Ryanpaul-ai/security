<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Lab</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; background: #f4f6f8; color: #263238;
            font-family: Arial, Helvetica, sans-serif; }
        main { width: 100%; max-width: 760px; }
        h1, .intro { text-align: center; }
        .intro { color: #718096; margin-bottom: 28px; }
        .choices { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        a { display: block; padding: 28px; background: white; border: 1px solid #e5e7eb;
            border-radius: 14px; color: inherit; text-decoration: none;
            box-shadow: 0 8px 25px rgba(0,0,0,.05); }
        a:hover { transform: translateY(-2px); }
        .unsecured { border-top: 5px solid #dc6262; }
        .secured { border-top: 5px solid #3978c6; }
        p { color: #718096; line-height: 1.5; }
        @media (max-width: 560px) { .choices { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<main>
    <h1>Security Lab</h1>
    <p class="intro">Choose an environment to begin the login and comment-section demonstration.</p>
    <section class="choices">
        <a class="unsecured" href="unsecured/">
            <h2>Unsecured Environment</h2>
            <p>Demonstrates a deliberately vulnerable login and comment section.</p>
            <strong>Open Unsecured Lab →</strong>
        </a>
        <a class="secured" href="secured/">
            <h2>Secured Environment</h2>
            <p>Demonstrates prepared statements, password verification, and safe output.</p>
            <strong>Open Secured Lab →</strong>
        </a>
    </section>
</main>
</body>
</html>
