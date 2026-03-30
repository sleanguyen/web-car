<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Database Connection
// Path goes up from client/account/ to web-car-main/ then into config/
include '../../config/db.php'; 

$msg = "";

// 2. Login Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE Email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verifying the hashed password (make sure you used password_hash in register.php)
        if (password_verify($password, $row['PasswordHash'])) {
            $_SESSION['user_id'] = $row['UserID'];
            $_SESSION['name'] = $row['FullName'];
            $_SESSION['role'] = $row['Role'];

            // Redirect back to root index
        if ($row['Role'] == 'Admin') {
            // Redirect to dashboard.php instead of index.php
            header("Location: ../../admin/dashboard.php");
        } else {
            header("Location: ../../index.php");
        }
        exit();
        } else {
            $msg = "<div class='error-alert'>Invalid Email or Password!</div>";
        }
    } else {
        $msg = "<div class='error-alert'>Account not found!</div>";
    }
}

// 3. Include the Header (This handles <html>, <head>, and <nav>)
include '../../includes/header.php'; 
?>

<style>
    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background-color: #f8fafc;
        padding: 20px;
    }
    .login-card {
        max-width: 450px;
        width: 100%;
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .login-card h2 {
        text-align: center;
        color: var(--secondary);
        margin-bottom: 30px;
        font-weight: 800;
        font-size: 2rem;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 700;
        color: var(--secondary);
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #eee;
        border-radius: 10px;
        font-size: 1rem;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }
    .form-control:focus {
        border-color: var(--primary);
        outline: none;
    }
    .btn-login {
        width: 100%;
        padding: 15px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }
    .btn-login:hover {
        background: #3da684;
        transform: translateY(-2px);
    }
    .error-alert {
        color: #e74c3c;
        text-align: center;
        font-weight: bold;
        padding: 12px;
        background: #fdf0ed;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .login-footer {
        text-align: center;
        margin-top: 25px;
        color: #64748b;
    }
    .login-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 800;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <h2>Welcome Back</h2>
        
        <?php echo $msg; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="name@example.com">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            
            <button type="submit" name="login" class="btn-login">Sign In</button>
        </form>
        
        <div class="login-footer">
            <p>Don't have an account? <a href="register.php">Register Now</a></p>
            <p style="margin-top: 10px;"><a href="forgot_password.php" style="color: #94a3b8; font-size: 0.9rem;">Forgot password?</a></p>
        </div>
    </div>
</div>

<?php 
// 4. Include the Footer
include '../../includes/footer.php'; 
?>