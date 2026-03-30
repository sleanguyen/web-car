<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/db.php';
require_once '../../includes/functions.php';

// 1. Logic: If coming from process.php, update the database status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $bookingId = (int)$_POST['booking_id'];
    
    // Update booking to 'Confirmed' because payment was "processed"
    $updateSql = "UPDATE bookings SET Status = 'Confirmed' WHERE BookingID = ? AND CustomerID = ?";
    if ($stmt = $conn->prepare($updateSql)) {
        $stmt->bind_param("ii", $bookingId, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
    }
} else {
    // If user just navigates here without a POST, grab the ID from URL or redirect
    $bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
}

// 2. Fetch the updated booking details to display on the receipt
$sql = "SELECT * FROM bookings WHERE BookingID = ? AND CustomerID = ?";
$booking = null;

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $bookingId, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
}

if (!$booking) {
    header("Location: ../booking/history.php");
    exit();
}

include '../../includes/header.php';
?>

<style>
    .receipt-wrapper {
        max-width: 700px;
        margin: 50px auto;
        background: #fff;
        padding: 0;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .receipt-header {
        background: var(--primary);
        color: white;
        padding: 30px;
        text-align: center;
    }
    .receipt-body {
        padding: 40px;
    }
    .success-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    .receipt-section {
        margin-bottom: 25px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }
    .receipt-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .label { font-weight: 700; color: #64748b; }
    .value { font-weight: 600; color: var(--secondary); }
    .total-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .total-price {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--primary);
    }
    .print-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 25px;
        background: var(--secondary);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 700;
        transition: 0.3s;
    }
    .print-btn:hover { opacity: 0.9; }

    @media print {
        .btn-nav, .print-btn, header, footer { display: none; }
        .receipt-wrapper { box-shadow: none; margin: 0; max-width: 100%; }
    }
</style>

<div class="container">
    <div class="receipt-wrapper">
        <div class="receipt-header">
            <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h1>Payment Confirmed</h1>
            <p>Order Reference: #<?php echo $booking['BookingID']; ?></p>
        </div>

        <div class="receipt-body">
            <div class="receipt-section">
                <h3 style="margin-bottom: 15px;">Journey Details</h3>
                <div class="receipt-row">
                    <span class="label">Pickup:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['PickupLocation']); ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Destination:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['Destination']); ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Date & Time:</span>
                    <span class="value"><?php echo formatDateTime($booking['PickupDateTime']); ?></span>
                </div>
            </div>

            <div class="receipt-section">
                <h3 style="margin-bottom: 15px;">Vehicle & Passengers</h3>
                <div class="receipt-row">
                    <span class="label">Vehicle Class:</span>
                    <span class="value"><?php echo htmlspecialchars($booking['VehicleSizeReq']); ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">No. of Passengers:</span>
                    <span class="value"><?php echo $booking['PassengerCount']; ?></span>
                </div>
            </div>

            <div class="total-box">
                <div>
                    <span class="label">Amount Paid</span>
                    <p style="font-size: 0.8rem; color: #94a3b8;">Includes 15% online discount</p>
                </div>
                <div class="total-price">
                    <?php echo formatCurrency($booking['TotalFare']); ?>
                </div>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button onclick="window.print()" class="print-btn">
                    <i class="fa-solid fa-print"></i> Print Receipt
                </button>
                <div style="margin-top: 15px;">
                    <a href="../booking/history.php" style="color: var(--primary); font-weight: 700; text-decoration: none;">View All My Bookings &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>