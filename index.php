<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UISocial</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="main-container">
        
        <div class="left-section">
            <div class="left-content">
                <div class="left-header">
                    <span>Selected Works</span>
                    <div class="buttons">
                        <a href="signup.php" class="header-btn sign-up-btn">Sign Up</a>
                        <a href="#" class="header-btn join-us-btn">Join Us</a>
                    </div>
                </div>

                <div class="left-footer">
                    <div class="profile-card">
                        <img src="https://encrypted-tbn2.gstatic.com/images?q=tbn:ANd9GcSzzZNMNl6iHEijxQjwGlXZOP6PXU4V-UOvSidDL-dBpxjJTDtVpXMVUkcmocYaG7faCunPAIJT" alt="Andrew.ui">
                        <div class="profile-info">
                            <h4>Username</h4>
                            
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
                <h1>Hi Designer</h1>
                <p>Welcome back! Please enter your details.</p>
            </div>

            <form action="login.php" method="post">
                
                <?php if (isset($_GET['error'])) { ?>
                    <p class="error"> <i class="fas fa-exclamation-circle"></i> <?php echo $_GET['error']; ?></p>
                <?php } ?>

                <?php if (isset($_GET['success'])) { ?>
                    <p class="success"> <i class="fas fa-check-circle"></i> <?php echo $_GET['success']; ?></p>
                <?php } ?>

                <div class="form-group">
                    <label for="uname">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i> <input type="text" id="uname" name="uname" placeholder="Enter your username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i> <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i> </div>
                </div>

                <div class="forgot-password">
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">Login</button>

                <div class="separator">or continue with</div>

                <a href="#" class="google-login-btn">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google Logo">
                    Google Account
                </a>
            </form>

            <div class="signup-link">
                Don't have an account? <a href="signup.php">Sign up</a>
            </div>

            <div class="social-icons">
                <a href="#" class="social-icon"><i class="fab fa-dribbble"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // toggle the eye slash icon
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>