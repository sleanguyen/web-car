<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../config/db.php';

$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch booking details to show the price
$sql = "SELECT TotalFare, PaymentMethod FROM bookings WHERE BookingID = ? AND CustomerID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $bookingId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) { die("Invalid Booking Reference."); }

include '../../includes/header.php';
?>

<style>
    .payment-container { max-width: 500px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: var(--shadow); }
    .price-badge { font-size: 2rem; color: var(--primary); text-align: center; font-weight: 800; margin: 20px 0; }
    .form-control { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    .btn-pay { width: 100%; padding: 15px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
</style>

<div class="payment-container">
    <h2 style="text-align: center;">Secure Payment</h2>
    <p style="text-align: center; color: #666;">Booking Ref: #<?php echo $bookingId; ?></p>
    <div class="price-badge">£<?php echo number_format($booking['TotalFare'], 2); ?></div>

    <?php if ($booking['PaymentMethod'] === 'Card'): ?>
        <form action="receipt.php" method="POST">
            <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
            <label>Cardholder Name</label>
            <input type="text" class="form-control" required placeholder="John Doe">
            
            <label>Card Number</label>
            <input type="text" class="form-control" required placeholder="1234 5678 9101 1121" maxlength="16">
            
            <div style="display: flex; gap: 10px;">
                <input type="text" class="form-control" placeholder="MM/YY" required>
                <input type="text" class="form-control" placeholder="CVV" required maxlength="3">
            </div>
            <button type="submit" name="pay_now" class="btn-pay">Pay with Credit Card</button>
        </form>

    <?php elseif ($booking['PaymentMethod'] === 'PayPal'): ?>
        <div style="text-align: center; padding: 20px; border: 2px dashed #0070ba; border-radius: 10px;">
            <i class="fa-brands fa-paypal" style="font-size: 3rem; color: #0070ba; margin-bottom: 15px;"></i>
            <p>You will be redirected to PayPal to complete your payment.</p>
            <form action="receipt.php" method="POST">
                <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                <button type="submit" name="pay_now" class="btn-pay" style="background: #0070ba;">Continue to PayPal</button>
            </form>
        </div>

    <?php else: ?>
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 10px;">
            <p>You chose <strong>Cash to Driver</strong>.</p>
            <form action="receipt.php" method="POST">
                <input type="hidden" name="booking_id" value="<?php echo $bookingId; ?>">
                <button type="submit" name="pay_now" class="btn-pay">Confirm Booking</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/header.php'; ?>