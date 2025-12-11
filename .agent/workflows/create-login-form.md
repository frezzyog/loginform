---
description: Step-by-step guide to create a complete login form system
---

# How to Create a Login Form

This workflow provides a complete guide to building a secure and modern login form with PHP and MySQL.

## Prerequisites
- XAMPP installed and running (Apache + MySQL)
- Basic knowledge of HTML, CSS, and PHP
- Text editor (VS Code, Sublime, etc.)

---

## Step 1: Set Up the Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database called `login_system`
3. Create a `users` table with the following structure:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4. Insert a test user (password is "test123"):

```sql
INSERT INTO users (username, email, password) 
VALUES ('testuser', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

---

## Step 2: Create Database Connection File

Create `config/database.php`:

```php
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'login_system');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```

---

## Step 3: Create the Login Form HTML

Create `index.php` with a modern split-screen design:

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Modern Design</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- Left side: Branding/Image -->
        <div class="left-panel">
            <div class="branding">
                <h1>Welcome Back</h1>
                <p>Sign in to continue to your dashboard</p>
            </div>
        </div>
        
        <!-- Right side: Login Form -->
        <div class="right-panel">
            <div class="login-form">
                <h2>Login</h2>
                
                <?php
                session_start();
                if (isset($_SESSION['error'])) {
                    echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
                    unset($_SESSION['error']);
                }
                ?>
                
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username or Email</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn-login">Sign In</button>
                </form>
                
                <div class="signup-link">
                    Don't have an account? <a href="signup.php">Sign up</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
```

---

## Step 4: Create Modern CSS Styling

Create `css/style.css` with a premium, modern design:

```css
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    height: 100vh;
    overflow: hidden;
}

.container {
    display: flex;
    height: 100vh;
}

/* Left Panel - Branding */
.left-panel {
    flex: 1;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.left-panel::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: url('../images/clouds-bg.png') repeat;
    animation: float 30s infinite linear;
    opacity: 0.2;
}

@keyframes float {
    from { transform: translate(0, 0); }
    to { transform: translate(-50%, -50%); }
}

.branding {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 2rem;
}

.branding h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.branding p {
    font-size: 1.2rem;
    opacity: 0.9;
}

/* Right Panel - Login Form */
.right-panel {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.login-form {
    background: white;
    padding: 3rem;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: 450px;
}

.login-form h2 {
    font-size: 2rem;
    color: #333;
    margin-bottom: 2rem;
    text-align: center;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #555;
    font-weight: 500;
}

.form-group input {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.remember-me {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.remember-me input {
    margin-right: 0.5rem;
}

.forgot-link {
    color: #667eea;
    text-decoration: none;
    transition: color 0.3s ease;
}

.forgot-link:hover {
    color: #764ba2;
}

.btn-login {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.btn-login:active {
    transform: translateY(0);
}

.signup-link {
    text-align: center;
    margin-top: 2rem;
    color: #666;
}

.signup-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.signup-link a:hover {
    text-decoration: underline;
}

.error-message {
    background: #fee;
    color: #c33;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    border-left: 4px solid #c33;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    
    .left-panel {
        flex: 0 0 200px;
    }
    
    .branding h1 {
        font-size: 2rem;
    }
    
    .branding p {
        font-size: 1rem;
    }
    
    .login-form {
        padding: 2rem;
    }
}
```

---

## Step 5: Create Login Processing Script

Create `login.php` to handle authentication:

```php
<?php
session_start();
require_once 'config/database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validate input
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        header('Location: index.php');
        exit();
    }
    
    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Password is correct, create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            
            // Handle "Remember Me" functionality
            if (isset($_POST['remember'])) {
                setcookie('user_id', $user['id'], time() + (86400 * 30), "/"); // 30 days
            }
            
            // Redirect to home page
            header('Location: home.php');
            exit();
        } else {
            $_SESSION['error'] = 'Invalid username or password';
            header('Location: index.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'Invalid username or password';
        header('Location: index.php');
        exit();
    }
    
    $stmt->close();
} else {
    // If accessed directly, redirect to login page
    header('Location: index.php');
    exit();
}

$conn->close();
?>
```

---

## Step 6: Create Protected Home Page

Create `home.php` for logged-in users:

```php
<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Welcome</title>
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
    <div class="dashboard">
        <header>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <a href="logout.php" class="btn-logout">Logout</a>
        </header>
        
        <main>
            <div class="user-info">
                <h2>Your Account Information</h2>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>
            </div>
        </main>
    </div>
</body>
</html>
```

---

## Step 7: Create Logout Functionality

Create `logout.php`:

```php
<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Delete remember me cookie if exists
if (isset($_COOKIE['user_id'])) {
    setcookie('user_id', '', time() - 3600, "/");
}

// Redirect to login page
header('Location: index.php');
exit();
?>
```

---

## Step 8: Test Your Login Form

1. Start XAMPP (Apache and MySQL)
2. Navigate to `http://localhost/login_system`
3. Try logging in with:
   - Username: `testuser`
   - Password: `test123`
4. Verify successful redirect to `home.php`
5. Test logout functionality
6. Test error messages with wrong credentials

---

## Security Best Practices

✅ **Always use prepared statements** to prevent SQL injection
✅ **Hash passwords** with `password_hash()` and verify with `password_verify()`
✅ **Use sessions** to maintain logged-in state
✅ **Sanitize output** with `htmlspecialchars()` to prevent XSS attacks
✅ **Use HTTPS** in production environments
✅ **Implement CSRF tokens** for form submissions
✅ **Add rate limiting** to prevent brute force attacks
✅ **Validate all input** on both client and server side

---

## Optional Enhancements

- Add password strength requirements
- Implement email verification
- Add "Forgot Password" functionality
- Enable Google OAuth login
- Add two-factor authentication (2FA)
- Implement password reset via email
- Add user profile management
- Create user registration/signup page

---

## Troubleshooting

**Issue: Can't connect to database**
- Check if MySQL is running in XAMPP
- Verify database credentials in `config/database.php`

**Issue: Session not working**
- Ensure `session_start()` is at the top of every page that uses sessions
- Check if cookies are enabled in browser

**Issue: Password not matching**
- Ensure you're using `password_hash()` when storing passwords
- Use `password_verify()` when checking passwords

**Issue: Styling not loading**
- Check file paths in `<link>` tags
- Ensure CSS file exists in correct location
- Clear browser cache
