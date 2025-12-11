<?php 
session_start(); 
include "db_conn.php";

if (isset($_POST['uname']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm_password'])) {

    function validate($data){
       $data = trim($data);
       $data = stripslashes($data);
       $data = htmlspecialchars($data);
       return $data;
    }

    $uname = validate($_POST['uname']);
    $email = validate($_POST['email']);
    $pass = validate($_POST['password']);
    $confirm_pass = validate($_POST['confirm_password']);

    // Store username and email in case of error
    $user_data = 'uname='. $uname. '&email='. $email;

    // Validation checks
    if (empty($uname)) {
        header("Location: signup.php?error=Username is required&$user_data");
        exit();
    } else if (empty($email)) {
        header("Location: signup.php?error=Email is required&$user_data");
        exit();
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: signup.php?error=Invalid email format&$user_data");
        exit();
    } else if (empty($pass)) {
        header("Location: signup.php?error=Password is required&$user_data");
        exit();
    } else if (strlen($pass) < 6) {
        header("Location: signup.php?error=Password must be at least 6 characters&$user_data");
        exit();
    } else if ($pass !== $confirm_pass) {
        header("Location: signup.php?error=Passwords do not match&$user_data");
        exit();
    } else {
        
        // Check if username already exists (using prepared statement)
        $sql_check_user = "SELECT * FROM users WHERE username=?";
        $stmt_user = mysqli_prepare($conn, $sql_check_user);
        mysqli_stmt_bind_param($stmt_user, "s", $uname);
        mysqli_stmt_execute($stmt_user);
        $result_user = mysqli_stmt_get_result($stmt_user);
        
        if (mysqli_num_rows($result_user) > 0) {
            mysqli_stmt_close($stmt_user);
            header("Location: signup.php?error=Username already taken&$user_data");
            exit();
        }
        mysqli_stmt_close($stmt_user);
        
        // Check if email already exists (using prepared statement)
        $sql_check_email = "SELECT * FROM users WHERE email=?";
        $stmt_email = mysqli_prepare($conn, $sql_check_email);
        mysqli_stmt_bind_param($stmt_email, "s", $email);
        mysqli_stmt_execute($stmt_email);
        $result_email = mysqli_stmt_get_result($stmt_email);
        
        if (mysqli_num_rows($result_email) > 0) {
            mysqli_stmt_close($stmt_email);
            header("Location: signup.php?error=Email already registered&$user_data");
            exit();
        }
        mysqli_stmt_close($stmt_email);

        // Hash the password
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        // Insert new user into database (using prepared statement)
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $uname, $email, $hashed_password);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            mysqli_stmt_close($stmt);
            // Registration successful
            header("Location: index.php?success=Account created successfully! Please login.");
            exit();
        } else {
            mysqli_stmt_close($stmt);
            header("Location: signup.php?error=Registration failed. Please try again.&$user_data");
            exit();
        }
    }

} else {
    header("Location: signup.php");
    exit();
}
