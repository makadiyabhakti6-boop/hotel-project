<?php
session_start();

// Simple hard-coded credentials. Change these for your own use.
$ADMIN_USER = 'admin';
$ADMIN_PASS = 'admin123'; // change this in production

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Villa Florence</title>
    <link rel="stylesheet" href="/hotel/assets/css/style.css">
    <style>
        body {
            background: radial-gradient(circle at top, #1f2937, #020617);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e5e7eb;
        }
        .login-card {
            width: 100%;
            max-width: 380px;
            background: #020617;
            border-radius: 1.2rem;
            padding: 1.8rem 1.6rem 1.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.8);
            border: 1px solid #1f2937;
        }
        .login-card h1 {
            margin-top: 0;
            margin-bottom: 0.4rem;
            font-size: 1.4rem;
        }
        .login-card p {
            margin-top: 0;
            margin-bottom: 1.1rem;
            font-size: 0.9rem;
            color: #9ca3af;
        }
        .login-card .form-row {
            margin-bottom: 0.9rem;
        }
        .login-card button.btn-primary {
            width: 100%;
            margin-top: 0.3rem;
        }
        .login-error {
            margin-bottom: 0.9rem;
        }
    </style>
</head>
<body>
<div class="login-card">
    <h1>Admin Login</h1>
    <p>Use your admin credentials to access the dashboard.</p>
    <?php if ($error): ?>
        <div class="alert alert-error login-error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    <form action="login.php" method="post">
        <div class="form-row">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Sign In</button>
    </form>
</div>
</body>
</html>


