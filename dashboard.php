<?php
require 'session.php';
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    if (
        !empty($_POST['csrf_token']) &&
        !empty($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: login.php');
        exit;
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$user_email = null;

if (!empty($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare('SELECT email FROM users WHERE id = :id');
    $stmt->bindParam(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        $user_email = $user['email'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        h1 {
            margin-top: 0;
            text-align: center;
            color: #333;
        }
        .user-info {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .actions {
            text-align: center;
        }
        button {
            padding: 10px 18px;
            border: none;
            background: #dc3545;
            color: #ffffff;
            font-size: 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #c82333;
        }
        a.login-link {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
        a.login-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Dashboard</h1>

    <?php if (!empty($_SESSION['user_id']) && $user_email !== null): ?>
        <p class="user-info">
            Logged In User:
            <?php echo htmlspecialchars($user_email, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <div class="actions">
            <form method="post" action="">
                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" name="logout">Logout</button>
            </form>
        </div>
    <?php else: ?>
        <p class="user-info">You are not logged in.</p>
        <div class="actions">
            <a class="login-link" href="login.php">Go to Login</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
