<?php
// Check if Google OAuth is configured
$google_enabled = false;
if (file_exists('google-config.php')) {
    require_once 'google-config.php';
    $google_enabled = (GOOGLE_CLIENT_ID !== 'YOUR_GOOGLE_CLIENT_ID_HERE' && GOOGLE_CLIENT_SECRET !== 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - UISocial</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="main-container">
        
        <div class="left-section">
            <div class="left-content">
                <div class="left-header">
                    <span>Create Account</span>
                    <div class="buttons">
                        <a href="index.php" class="header-btn sign-up-btn">Login</a>
                        <a href="#" class="header-btn join-us-btn">Join Us</a>
                    </div>
                </div>

                <div class="left-footer">
                    <div class="profile-card">
                        <img src="https://i.pinimg.com/736x/02/90/bb/0290bb1a6ab0fc2d3f5f0a6f05968f5e.jpg" alt="Username">
                        <div class="profile-info">
                            <h4>Join Our Community</h4>
                            <p>Start your journey today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="right-header">
                <div class="logo">UISOCIAL</div>
                <div class="lang-select">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/83/Flag_of_Cambodia.svg" alt="Flag"> EN <i class="fas fa-chevron-down" style="margin-left:5px; font-size: 10px;"></i>
                </div>
            </div>

            <div class="welcome-text">
                <h1>Create Account</h1>
                <p>Join us today! Please fill in your details.</p>
            </div>

            <form action="signup_process.php" method="post">
                
                <?php if (isset($_GET['error'])) { ?>
                    <p class="error"> <i class="fas fa-exclamation-circle"></i> <?php echo $_GET['error']; ?></p>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <p class="success"> <i class="fas fa-check-circle"></i> <?php echo $_GET['success']; ?></p>
                <?php } ?>

                <div class="form-group">
                    <label for="uname">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i> 
                        <input type="text" id="uname" name="uname" placeholder="Choose a username" 
                               value="<?php echo isset($_GET['uname']) ? $_GET['uname'] : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i> 
                        <input type="email" id="email" name="email" placeholder="Enter your email" 
                               value="<?php echo isset($_GET['email']) ? $_GET['email'] : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i> 
                        <input type="password" id="password" name="password" placeholder="Create a password" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i> 
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        <i class="fas fa-eye toggle-password" id="toggleConfirmPassword"></i>
                    </div>
                </div>

                <button type="submit" class="login-btn">Sign Up</button>

                <?php if ($google_enabled) { ?>
                <div class="separator">or continue with</div>

                <a href="google-login.php" class="google-login-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Logo">
                    Google Account
                </a>
                <?php } ?>
            </form>

            <div class="signup-link">
                Already have an account? <a href="index.php">Login</a>
            </div>

            <div class="social-icons">
                <a href="#" class="social-icon"><i class="fab fa-dribbble"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });

        // Toggle confirm password visibility
        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#confirm_password');

        toggleConfirmPassword.addEventListener('click', function (e) {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>
