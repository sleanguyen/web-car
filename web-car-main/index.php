<?php
// index.php (Root Directory)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// REDIRECT ADMINS: If logged in as admin, send them to the dashboard immediately
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin') {
    header("Location: admin/dashboard.php");
    exit();
}

require_once 'config/db.php';

// Fetch the latest 5-star reviews for the testimonials slider
$reviews = [];
$rSql = "SELECT r.Rating, r.Comment, u.FullName 
         FROM reviews r 
         JOIN bookings b ON r.BookingID = b.BookingID
         JOIN users u ON b.CustomerID = u.UserID
         WHERE r.Rating = 5 
         ORDER BY r.CreatedAt DESC LIMIT 5";
if ($rResult = $conn->query($rSql)) {
    while ($row = $rResult->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// Include the global header
include 'includes/header.php';
?>

<section class="hero-banner" style="background-image: url('assets/images/banner-xe.jpg');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">Your Journey, Your Way.</h1>
        <p style="font-size: 1.2rem; font-weight: 600; text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
            Book a premium minicab instantly and get a <span style="color: #9BC53D;">15% discount</span> online.
        </p>

        <div class="search-box-floating">
            <form action="client/booking/create.php" method="GET" style="display: flex; gap: 15px; width: 100%; align-items: flex-end; flex-wrap: wrap;">
                
                <div class="search-group">
                    <label><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> Pick-up</label>
                    <input type="text" name="pickup" class="search-input" placeholder="Enter location..." required>
                </div>
                
                <div class="search-group">
                    <label><i class="fa-solid fa-flag-checkered" style="color: var(--primary);"></i> Destination</label>
                    <input type="text" name="dest" class="search-input" placeholder="Where to?" required>
                </div>
                
                <div class="search-group">
                    <label><i class="fa-regular fa-calendar"></i> Date</label>
                    <input type="date" name="date" class="search-input" min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <button type="submit" class="btn-search">Book Now</button>
            </form>
        </div>
    </div>
</section>

<section style="background-color: var(--white); padding: 60px 20px;">
    <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
        <h2 class="section-title">Why Choose PrivateHire Cars?</h2>
        <div style="display: flex; gap: 30px; justify-content: center; flex-wrap: wrap; margin-top: 40px;">
            <div style="flex: 1; min-width: 250px; padding: 20px;">
                <i class="fa-solid fa-tags" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <h3 style="color: var(--secondary); margin-bottom: 10px;">15% Online Discount</h3>
                <p style="color: #666;">Save money instantly every time you book through our digital portal instead of calling.</p>
            </div>
            <div style="flex: 1; min-width: 250px; padding: 20px;">
                <i class="fa-solid fa-shield-halved" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <h3 style="color: var(--secondary); margin-bottom: 10px;">Guaranteed Safety</h3>
                <p style="color: #666;">Receive an automated SMS with your driver's exact car details 15 minutes before pickup.</p>
            </div>
            <div style="flex: 1; min-width: 250px; padding: 20px;">
                <i class="fa-solid fa-clock-rotate-left" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <h3 style="color: var(--secondary); margin-bottom: 10px;">Total Flexibility</h3>
                <p style="color: #666;">Amend or cancel your scheduled journeys online up to 24 hours before departure.</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($reviews)): ?>
<section class="reviews-section">
    <h2 class="section-title">What Our Customers Say</h2>
    <p style="color: #666; margin-bottom: 30px;">Real reviews from our recent passengers.</p>
    
    <div class="reviews-container" id="reviews-slider">
        <?php foreach ($reviews as $review): ?>
            <div class="review-card">
                <div>
                    <div class="stars">
                        <?php for($i=0; $i<$review['Rating']; $i++) { echo '<i class="fa-solid fa-star"></i>'; } ?>
                    </div>
                    <p class="review-text">"<?php echo htmlspecialchars($review['Comment']); ?>"</p>
                </div>
                <div class="reviewer-info">
                    <div class="reviewer-avatar">
                        <?php echo strtoupper(substr($review['FullName'], 0, 1)); ?>
                    </div>
                    <div class="reviewer-details">
                        <h4><?php echo htmlspecialchars($review['FullName']); ?></h4>
                        <p>Verified Customer</p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<script>
    const slider = document.getElementById('reviews-slider');
    let isDown = false;
    let startX;
    let scrollLeft;

    if (slider) {
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2; 
            slider.scrollLeft = scrollLeft - walk;
        });
    }
</script>

<?php include 'includes/footer.php'; ?>