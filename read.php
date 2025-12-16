<?php
session_start();
include 'dbconnect.php';

$sql = "SELECT id, username, role, created_at FROM Users";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching users: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User List - User Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User List</h1>
            <div class="header-buttons">
                <a href="create.php" class="btn btn-primary">Create User</a>
                <a href="Dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>

        <?php
        if (mysqli_num_rows($result) > 0) {
        ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            $userId = htmlspecialchars($row['id']);
                            $username = htmlspecialchars($row['username']);
                            $role = htmlspecialchars($row['role']);
                            $createdAt = htmlspecialchars($row['created_at']);
                            
                            echo "<tr onmouseover=\"this.style.cursor='pointer'\">";
                            echo "<td>" . $userId . "</td>";
                            echo "<td>" . $username . "</td>";
                            echo "<td><strong>" . $role . "</strong></td>";
                            echo "<td>" . $createdAt . "</td>";
                            echo "<td>
                                <div class='action-buttons'>
                                    <button class='btn-edit' onclick=\"showUserModal($userId, '$username', '$role', '$createdAt')\">Edit</button>
                                    <a href='delete.php?id=$userId' class='btn-delete'>Delete</a>
                                </div>
                            </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php
        } else {
            echo "<div class='no-users'>No users found. <a href='create.php'>Create one now</a></div>";
        }

        mysqli_close($conn);
        ?>
    </div>

    <!-- Modal Overlay -->
    <div class="modal-overlay" id="modalOverlay" onclick="closeUserModal()"></div>

    <!-- User Detail Modal -->
    <div class="user-card" id="userModal">
        <h2>User Details</h2>
        <p><span class="label">ID:</span> <span id="modalUserId"></span></p>
        <p><span class="label">Username:</span> <span id="modalUsername"></span></p>
        <p><span class="label">Role:</span> <span id="modalRole"></span></p>
        <p><span class="label">Created At:</span> <span id="modalCreatedAt"></span></p>
        <div class="modal-buttons">
            <button class="modal-close" onclick="closeUserModal()">Cancel</button>
            <button class="modal-edit" onclick="editUser(document.getElementById('modalUserId').textContent)">Edit User</button>
        </div>
    </div>

    <script>
        function showUserModal(id, username, role, createdAt) {
            document.getElementById('modalUserId').textContent = id;
            document.getElementById('modalUsername').textContent = username;
            document.getElementById('modalRole').textContent = role;
            document.getElementById('modalCreatedAt').textContent = createdAt;
            
            document.getElementById('modalOverlay').classList.add('active');
            document.getElementById('userModal').classList.add('active');
        }

        function closeUserModal() {
            document.getElementById('modalOverlay').classList.remove('active');
            document.getElementById('userModal').classList.remove('active');
        }

        function editUser(userId) {
            window.location.href = 'update.php?id=' + userId;
        }

        // Close modal when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeUserModal();
            }
        });
    </script>
