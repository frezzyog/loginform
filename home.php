<?php 
session_start();

// Check if user is logged in
if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - UISocial</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .dashboard-container {
            background: white;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 50px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .welcome-section {
            margin-bottom: 30px;
        }

        .welcome-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 48px;
        }

        h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .user-name {
            color: #e74c3c;
            font-weight: 700;
        }

        p {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .user-info {
            background: #f0f2f5;
            padding: 25px;
            border-radius: 15px;
            margin: 30px 0;
            text-align: left;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item i {
            width: 30px;
            color: #e74c3c;
            font-size: 18px;
        }

        .info-label {
            font-weight: 600;
            color: #2c3e50;
            margin-right: 10px;
        }

        .info-value {
            color: #666;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: #e74c3c;
            color: white;
        }

        .btn-primary:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #f0f2f5;
            color: #2c3e50;
        }

        .btn-secondary:hover {
            background-color: #e0e2e5;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .dashboard-container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="welcome-section">
            <div class="welcome-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h1>Welcome, <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>!</h1>
            <p>You have successfully logged in to UISocial</p>
        </div>

        <div class="user-info">
            <div class="info-item">
                <i class="fas fa-user"></i>
                <span class="info-label">Username:</span>
                <span class="info-value"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
            </div>
            <div class="info-item">
                <i class="fas fa-id-card"></i>
                <span class="info-label">User ID:</span>
                <span class="info-value">#<?php echo htmlspecialchars($_SESSION['id']); ?></span>
            </div>
        </div>

        <div class="action-buttons">
            <a href="#" class="btn btn-primary">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</body>
</html>

<?php 
} else {
     header("Location: index.php");
     exit();
}
?>