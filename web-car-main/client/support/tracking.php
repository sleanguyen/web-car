<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../config/db.php';
require_once '../../includes/functions.php';

$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$booking = null;

if ($bookingId > 0) {
    $sql = "SELECT * FROM bookings WHERE BookingID = ? AND CustomerID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bookingId, $_SESSION['user_id']);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
}

include '../../includes/header.php';
?>

<style>
    .tracking-wrapper { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 16px; padding: 40px; box-shadow: var(--shadow); }
    .timeline { display: flex; justify-content: space-between; position: relative; margin-top: 40px; }
    .timeline::before { content: ''; position: absolute; top: 15px; left: 0; width: 100%; height: 4px; background: #eee; z-index: 1; }
    .step { position: relative; z-index: 2; text-align: center; width: 25%; }
    .step-icon { width: 35px; height: 35px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; border: 3px solid #fff; }
    .active .step-icon { background: var(--primary); color: #fff; }
    .active .step-text { color: var(--primary); font-weight: 700; }
    .step-text { font-size: 0.85rem; color: #888; }
</style>

<div class="container">
    <div class="tracking-wrapper">
        <h2 style="text-align: center;">Live Ride Tracking</h2>
        
        <?php if (!$booking): ?>
            <p style="text-align: center; padding: 20px;">Please select a valid booking from your history to track.</p>
        <?php else: ?>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
                <p><strong>Route:</strong> <?php echo htmlspecialchars($booking['PickupLocation']); ?> <i class="fa-solid fa-arrow-right"></i> <?php echo htmlspecialchars($booking['Destination']); ?></p>
                <p><strong>Status:</strong> <?php echo getStatusBadge($booking['Status']); ?></p>
            </div>

            <div class="timeline">
                <div class="step active">
                    <div class="step-icon"><i class="fa-solid fa-check"></i></div>
                    <div class="step-text">Confirmed</div>
                </div>
                <div class="step active">
                    <div class="step-icon"><i class="fa-solid fa-car-side"></i></div>
                    <div class="step-text">Driver Assigned</div>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fa-solid fa-location-crosshairs"></i></div>
                    <div class="step-text">Near Pickup</div>
                </div>
                <div class="step">
                    <div class="step-icon"><i class="fa-solid fa-house-chimney"></i></div>
                    <div class="step-text">Arrived</div>
                </div>
            </div>
            
            <div style="margin-top: 50px; text-align: center;">
                <div style="height: 300px; background: #e0e0e0; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #666;">
                    <p><i class="fa-solid fa-map-location-dot"></i> Live Map Simulation Loading...</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>