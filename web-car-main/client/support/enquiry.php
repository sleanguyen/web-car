<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once '../../config/db.php';
$message = "";

// Security: Ensure only logged-in users can submit
if (!isset($_SESSION['user_id'])) {
    header("Location: ../account/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $subject = $conn->real_escape_string(trim($_POST['subject']));
    $content = $conn->real_escape_string(trim($_POST['message']));
    
    // Check if a booking ID was provided
    $bookingId = !empty($_POST['booking_id']) ? (int)$_POST['booking_id'] : "NULL";

    // Insert into the new enquiries table
    $sql = "INSERT INTO enquiries (UserID, BookingID, Subject, Message, Status) 
            VALUES ('$userId', $bookingId, '$subject', '$content', 'Pending')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'><i class='fa-solid fa-paper-plane'></i> Your enquiry has been sent! Our team will contact you shortly.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

include '../../includes/header.php'; 
?>

<style>
    .support-wrapper { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 16px; box-shadow: var(--shadow); padding: 40px; }
    .form-control { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    .btn-submit { width: 100%; padding: 15px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
</style>

<div class="container">
    <div class="support-wrapper">
        <h2 style="text-align: center; color: var(--secondary); margin-bottom: 25px;">Contact Support</h2>
        <?php if ($message) echo $message; ?>
        
        <form action="" method="POST">
            <label style="font-weight: 700;">Subject</label>
            <input type="text" name="subject" class="form-control" placeholder="e.g., Booking Amendment Help" required>
            
            <label style="font-weight: 700;">Booking Reference (Optional)</label>
            <input type="number" name="booking_id" class="form-control" 
                   value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>" 
                   placeholder="e.g., 1024">
            
            <label style="font-weight: 700;">Your Message</label>
            <textarea name="message" class="form-control" rows="5" placeholder="How can we help you today?" required></textarea>
            
            <button type="submit" class="btn-submit">Send Message</button>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>