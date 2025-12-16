<?php
include 'dbconnect.php';

$err = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id       = intval($_POST['id']);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = trim($_POST['role'] ?? '');

    if (empty($username) || empty($password) || empty($role)) {
        $err = "All fields are required.";
    } else {
        // Check if new username already exists (but not for the current user)
        $checkSql = "SELECT id FROM Users WHERE username = ? AND id != ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);
        mysqli_stmt_bind_param($checkStmt, "si", $username, $id);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);

        if (mysqli_num_rows($checkResult) > 0) {
            $err = "Username already exists! Please choose a different one.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sqlUpdate = "UPDATE Users SET username=?, password=?, role=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sqlUpdate);
            mysqli_stmt_bind_param($stmt, "sssi", $username, $hashedPassword, $role, $id);

            if (mysqli_stmt_execute($stmt)) {
                $success = "User updated successfully! Redirecting...";
                header("refresh:2;url=read.php");
            } else {
                $err = "Error updating user: " . mysqli_error($conn);
            }
        }
    }
}

$user = null;
if (isset($_GET['id']) || (isset($_POST['id']) && !empty($success))) {
    $id = intval($_GET['id'] ?? $_POST['id']);
    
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
    <title>Edit User - User Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            max-width: 650px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border: none;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .subtitle {
            color: var(--gray);
            font-size: 15px;
        }

        .user-info {
            background: var(--primary);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 35px;
            text-align: center;
        }

        .user-info p {
            margin: 8px 0;
        }

        .user-id {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 10px;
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

        input, select {
            width: 100%;
            padding: 14px;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
            background: var(--light);
        }

        .input-helper {
            font-size: 13px;
            color: var(--gray);
            margin-top: 6px;
        }

        .password-strength {
            height: 5px;
            background: #E0E0E0;
            border-radius: 3px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .strength-bar.weak {
            width: 33%;
            background: #DC3545;
        }

        .strength-bar.medium {
            width: 66%;
            background: #FFC107;
        }

        .strength-bar.strong {
            width: 100%;
            background: var(--success);
        }

        .strength-text {
            font-size: 12px;
            color: var(--gray);
            margin-top: 4px;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 35px;
        }

        button[type="submit"], .btn-cancel {
            padding: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        button[type="submit"] {
            background: var(--secondary);
            color: white;
        }

        button[type="submit"]:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
        }

        .btn-cancel {
            background: var(--gray);
            color: white;
        }

        .btn-cancel:hover {
            background: var(--dark);
            transform: translateY(-2px);
        }

        .err {
            background: #FFE5E5;
            color: #DC3545;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #DC3545;
            font-weight: 600;
        }

        .success {
            background: #D4EDDA;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #28A745;
            font-weight: 600;
        }

        .not-found {
            background: white;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            text-align: center;
            color: #DC3545;
            margin: 40px auto;
            max-width: 450px;
        }

        .not-found h2 {
            font-size: 28px;
            margin-bottom: 15px;
            border: none;
        }

        .not-found a {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: var(--secondary);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .not-found a:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .card {
                padding: 30px;
            }

            h1 {
                font-size: 26px;
            }

            .form-actions {
                grid-template-columns: 1fr;
            }

            button[type="submit"], .btn-cancel {
                width: 100%;
            }
        }
    </style>
</head>
<body>
</head>
<body>
    <div class="container">
        <?php if ($user): ?>
            <div class="card">
                <div class="header">
                    <h1>Edit User</h1>
                    <p class="subtitle">Modify user information and settings</p>
                </div>

                <div class="user-info">
                    <p class="user-id">User ID: #<?= $user['id'] ?></p>
                    <p style="font-size: 18px; font-weight: 600; margin: 8px 0 0 0;">@<?= htmlspecialchars($user['username']) ?></p>
                </div>

                <?php if($err): ?>
                    <div class="err"><?= htmlspecialchars($err) ?></div>
                <?php endif; ?>

                <?php if($success): ?>
                    <div class="success"><?= htmlspecialchars($success) ?></div>
                <?php else: ?>
                    <form method="POST" id="editForm">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required minlength="3" maxlength="50">
                            <div class="input-helper">Username must be 3-50 characters</div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter new password" required minlength="6">
                            <div class="password-strength">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="strength-text" id="strengthText">Password strength: Weak</div>
                            <div class="input-helper">Must be at least 6 characters</div>
                        </div>

                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role" required>
                                <option value="">Select a role...</option>
                                <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                <option value="player" <?php if($user['role'] == 'player') echo 'selected'; ?>>Player</option>
                                <option value="agent" <?php if($user['role'] == 'agent') echo 'selected'; ?>>Agent</option>
                                <option value="club_manager" <?php if($user['role'] == 'club_manager') echo 'selected'; ?>>Club Manager</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit">Update User</button>
                            <a href="read.php" class="btn-cancel">← Cancel</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="not-found">
                 <h2>User Not Found</h2>
                <p>The user you're trying to edit doesn't exist.</p>
                <a href="read.php">← Back to User List</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 'Weak';
            let strengthClass = 'weak';
            
            if (password.length >= 6) {
                if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
                    strength = 'Strong';
                    strengthClass = 'strong';
                } else if (password.length >= 8 || /[A-Z]/.test(password) || /[0-9]/.test(password)) {
                    strength = 'Medium';
                    strengthClass = 'medium';
                }
            }
            
            strengthBar.className = 'strength-bar ' + strengthClass;
            strengthText.textContent = 'Password strength: ' + strength;
        });

        // Form validation feedback
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (username.length < 3) {
                alert('Username must be at least 3 characters long');
                e.preventDefault();
            } else if (password.length < 6) {
                alert('Password must be at least 6 characters long');
                e.preventDefault();
            }
        });

        // Auto-format username (remove spaces, convert to lowercase)
        document.getElementById('username').addEventListener('change', function() {
            this.value = this.value.trim().toLowerCase().replace(/\s+/g, '');
        });
    </script>
</body>
</html>
