<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            text-align: center;
            padding: 50px;
        }
        h1 {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        p {
            font-size: 20px;
            margin-bottom: 20px;
        }
        a {
            text-decoration: none;
            color: #007bff;
            font-size: 18px;
        }
        a:hover {
            text-decoration: underline;
        }
        .error-container {
            max-width: 600px;
            margin: auto;
        }
        .nav-links {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="error-container">
    <h1>404</h1>
    <p>We couldn't find the page you were looking for.</p>
    <p>But don't worry, you can return to the homepage and find your way from there.</p>
    <div class="nav-links">
        <a href="{{ url('/') }}">Go Back</a>
    </div>
</div>
</body>
</html>
