<?php
include 'dbconnect.php';

$user = null;
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);

    $sqlDelete = "DELETE FROM Users WHERE id=?";
    $stmt = mysqli_prepare($conn, $sqlDelete);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: read.php");
        exit();
    } else {
        $message = "Error deleting user: " . mysqli_error($conn);
    }
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $sql = "SELECT id, username, role FROM Users WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User - User Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .delete-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .delete-container h1 {
            text-align: center;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        .delete-info {
            background: #fadbd8;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        .delete-info p {
            margin: 10px 0;
            color: #333;
        }

        .delete-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .delete-btn {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .cancel-btn {
            background: #95a5a6;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .cancel-btn:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .not-found {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            color: #e74c3c;
            margin: 50px auto;
            max-width: 400px;
        }

        .not-found a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php if ($user): ?>
        <div class="delete-container">
            <h1>Delete User</h1>
            <div class="delete-info">
                <p>Are you sure you want to delete this user? This action cannot be undone.</p>
                <p><strong>ID:</strong> <?= htmlspecialchars($user['id']) ?></p>
                <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
                <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
            </div>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                <div class="delete-actions">
                        <button type="submit" class="delete-btn">Delete</button>
                    <a href="read.php" class="cancel-btn">← Cancel</a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="not-found">
              <h2>User Not Found</h2>
            <p>The user you're trying to delete doesn't exist.</p>
            <a href="read.php">← Back to User List</a>
        </div>
    <?php endif; ?>
</body>
</html>
