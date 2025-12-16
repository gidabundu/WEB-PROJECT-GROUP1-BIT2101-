<?php
session_start();
include 'dbconnect.php';

$err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $err = "Username and password are required.";
    } else {
        $sql = "SELECT id, username, password, role FROM Users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: Dashboard.php");
            exit();
        } else {
            $err = "Invalid username or password.";
        }
    }
}

mysqli_close($conn);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - User Management System</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
        background-color: var(--light);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .login-container {
        background: white;
        padding: 60px;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 500px;
    }

    .login-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .login-header h1 {
        font-size: 32px;
        margin-bottom: 10px;
        color: var(--primary);
    }

    .login-subtitle {
        color: var(--gray);
        font-size: 16px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: var(--dark);
        font-weight: 600;
        font-size: 15px;
    }

    input {
        width: 100%;
        padding: 14px;
        border: 2px solid #E0E0E0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    input:focus {
        outline: none;
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
    }

    button[type="submit"] {
        width: 100%;
        padding: 14px;
        background: var(--secondary);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    button[type="submit"]:hover {
        background: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
    }

    .err {
        background: #FFE5E5;
        color: #DC3545;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 25px;
        text-align: center;
        font-weight: 600;
        border-left: 4px solid #DC3545;
    }

    .info {
        text-align: center;
        color: var(--gray);
        margin-top: 25px;
        font-size: 15px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <h1>Sign In</h1>
      <p class="login-subtitle">Welcome back to Annak Football Agency</p>
    </div>
    
    <?php if($err): ?><div class="err"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post">
      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" placeholder="Enter your username" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="Enter your password" required>
      </div>
      <button type="submit">Login</button>
    </form>
    <div class="info">
      <p>Please enter your credentials to continue.</p>
    </div>
  </div>
</body>
</html>
