<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary: #0A2463;
            --secondary: #FF6B35;
            --accent: #3E92CC;
            --light: #F8F9FA;
            --dark: #1E1E24;
            --gray: #6C757D;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--light);
            min-height: 100vh;
            font-family: 'Open Sans', sans-serif;
        }

        header {
            background: white;
            padding: 25px 0;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            gap: 20px;
        }

        .header-content h1 {
            color: var(--primary);
            font-size: 28px;
            margin: 0;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logout-btn {
            background: var(--secondary);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.2);
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(10, 36, 99, 0.3);
        }

        .logout-btn:active {
            transform: translateY(0);
        }

        .main-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .nav-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .nav-btn {
            background: white;
            padding: 28px 20px;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            border: 2px solid transparent;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--secondary);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .nav-btn:hover::before {
            left: 0;
        }

        .nav-btn:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(255, 107, 53, 0.25);
            color: white;
        }

        .nav-btn:active {
            transform: translateY(-4px);
        }

        .nav-btn-icon {
            font-size: 36px;
            display: block;
        }

        .content-section {
            background: white;
            border-radius: 4px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            display: none;
            animation: slideIn 0.5s ease;
            max-width: 100%;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-section.active {
            display: block;
        }

        .content-section h2 {
            color: var(--primary);
            margin-bottom: 25px;
            font-size: 28px;
            border-bottom: 3px solid var(--secondary);
            padding-bottom: 15px;
            font-weight: 700;
        }

        .content-section p {
            color: var(--gray);
            margin-bottom: 20px;
            font-size: 16px;
            line-height: 1.6;
        }

        .content-section ul {
            margin: 20px 0 30px 0;
            padding-left: 25px;
            font-size: 16px;
            line-height: 1.8;
            color: var(--gray);
        }

        .content-section ul li {
            margin-bottom: 15px;
        }

        .content-section a {
            display: inline-block;
            padding: 12px 30px;
            background: var(--secondary);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.2);
            border: 2px solid transparent;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 13px;
        }

        .content-section a:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(10, 36, 99, 0.3);
        }

        .content-section a:active {
            transform: translateY(-1px);
        }

        .form-group {
            margin-bottom: 20px;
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
            padding: 13px 15px;
            border: 2px solid #E0E0E0;
            border-radius: 4px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:hover, select:hover {
            border-color: var(--accent);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
            background: #fafbfc;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 700;
            cursor: pointer;
            font-size: 15px;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button[type="submit"]:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(10, 36, 99, 0.3);
        }

        button[type="submit"]:active {
            transform: translateY(-1px);
        }

        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-card {
            background: rgba(62, 146, 204, 0.1);
            padding: 20px;
            border-radius: 4px;
            border-left: 4px solid var(--accent);
            margin: 20px 0;
            color: var(--dark);
        }

        @media (max-width: 1024px) {
            .main-container {
                margin: 30px auto;
            }

            .content-section {
                padding: 30px;
            }

            .grid-form {
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .header-content h1 {
                font-size: 24px;
            }

            .nav-buttons {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .nav-btn {
                padding: 20px;
            }

            .grid-form {
                grid-template-columns: 1fr;
            }

            .content-section {
                padding: 25px;
                margin-bottom: 20px;
            }

            .content-section h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 480px) {
            .header-content h1 {
                font-size: 20px;
            }

            .logout-btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            .nav-btn-icon {
                font-size: 28px;
            }

            .content-section {
                padding: 20px;
            }

            .content-section h2 {
                font-size: 20px;
            }

            .content-section p, .content-section ul {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>User Management System</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <div class="main-container">
        <!-- Quick Navigation -->
        <div class="nav-buttons">
            <a href="read.php" class="nav-btn" onclick="showSection('view'); return True;">
                <span>View Users</span>
            </a>
            <a href="create.php" class="nav-btn">
                <span>Create User</span>
            </a>
            <a href="index.html" class="nav-btn">
                <span>Home</span>
            </a>
        </div>

        <!-- View Users Section -->
        <div id="view" class="content-section active">
            <h2>View All Users</h2>
            <p>Access and manage all users in the system. View user details, edit information, or delete users as needed.</p>
            <div class="info-card">
                <strong>Tip:</strong> Click the button below to view all registered users with their roles and creation dates.
            </div>
            <a href="read.php">
                View All Users →
            </a>
        </div>

        <!-- Home Section -->
        <div id="home" class="content-section">
            <h2>Welcome to User Management</h2>
            <p>This is your centralized dashboard for managing users in the system. You have complete control over user operations:</p>
            <ul>
                <li><strong>View Users:</strong> See all users in an organized table format with full details</li>
                <li><strong>Create User:</strong> Add new users to the system with different roles</li>
                <li><strong>Edit User:</strong> Update user information from the user list</li>
                <li><strong>Delete User:</strong> Remove users from the system securely</li>
            </ul>
            <div class="info-card">
                <strong>Quick Start:</strong> Use the navigation buttons above to get started. Each button is interactive and will guide you through the necessary operations.
            </div>
        </div>
    </div>

    <script>
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            const activeSection = document.getElementById(sectionId);
            if (activeSection) {
                activeSection.classList.add('active');
            }
        }
    </script>
</body>
</html>
