<?php
session_start();
include '../../config/db.php';

$msg = "";
$step = 1; // Step 1: Verify Identity, Step 2: Reset Password

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // STEP 1: VERIFY IDENTITY
    if (isset($_POST['verify_user'])) {
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $citizen_id = $conn->real_escape_string($_POST['citizen_id']);

        $sql = "SELECT * FROM Users WHERE Email = '$email' AND PhoneNumber = '$phone' AND CitizenID = '$citizen_id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['reset_email'] = $email;
            $step = 2; // Move to password reset
        } else {
            $msg = "<p style='color: #e74c3c; text-align: center; font-weight: bold; padding: 10px; background: #fdf0ed; border-radius: 8px;'>Identity verification failed!</p>";
        }
    }

    // STEP 2: UPDATE PASSWORD
    if (isset($_POST['reset_password'])) {
        $new_pass = $_POST['new_password'];
        $conf_pass = $_POST['confirm_password'];
        $email = $_SESSION['reset_email'];

        if ($new_pass === $conf_pass) {
            $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
            $sql = "UPDATE Users SET PasswordHash = '$hashed_password' WHERE Email = '$email'";
            
            if ($conn->query($sql) === TRUE) {
                unset($_SESSION['reset_email']);
                echo "<script>alert('Password updated successfully!'); window.location.href = 'login.php';</script>";
                exit();
            }
        } else {
            $step = 2; // Keep them on step 2
            $msg = "<p style='color: #e74c3c; text-align: center; font-weight: bold; padding: 10px; background: #fdf0ed; border-radius: 8px;'>Passwords do not match!</p>";
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div style="max-width: 500px; margin: 80px auto; padding: 40px 30px; background: #fff; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: var(--secondary); margin-bottom: 25px; font-weight: 800;">Reset Password</h2>
    
    <?php echo $msg; ?>

    <?php if ($step == 1): ?>
        <form method="POST">
            <div style="margin-bottom: 20px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 20px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">Registered Phone Number</label>
                <input type="text" name="phone" required style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 30px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">Citizen ID / Passport</label>
                <input type="text" name="citizen_id" required style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box;">
            </div>
            <button type="submit" name="verify_user" style="width: 100%; padding: 15px; background: var(--secondary); color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Verify Identity</button>
        </form>
    <?php else: ?>
        <form method="POST">
            <div style="margin-bottom: 20px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">New Password</label>
                <input type="password" name="new_password" required style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 30px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">Confirm New Password</label>
                <input type="password" name="confirm_password" required style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box;">
            </div>
            <button type="submit" name="reset_password" style="width: 100%; padding: 15px; background: var(--primary); color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Update Password</button>
        </form>
    <?php endif; ?>

    <p style="text-align: center; margin-top: 25px;">
        <a href="login.php" style="color: var(--primary); font-weight: 800; text-decoration: none;">Back to Login</a>
    </p>
</div>

<?php include '../../includes/footer.php'; ?>