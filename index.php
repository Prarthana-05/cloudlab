<?php
echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        header {
            background-color: #0078d7;
            color: white;
            padding: 15px 20px;
            text-align: center;
            border-radius: 5px;
        }
        main {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 {
            margin-top: 0;
        }
        p {
            font-size: 1.1em;
        }
        footer {
            margin-top: 50px;
            text-align: center;
            color: #888;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header>
        <h1>Student Portal</h1>
    </header>
    <main>
        <h2>Welcome!</h2>
        <p>This is a simple PHP application deployed on Azure App Service.</p>
        <p>Use this portal to manage course enrollments, attendance, and schedules.</p>
        <p>Stay tuned for more features!</p>
    </main>
    <footer>
        &copy; 2025 Your University
    </footer>
</body>
</html>
HTML;
?>
