<?php
// admin/dashboard.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Step 1: Fix the connection path
require_once '../config/db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php"); 
    exit();
}

// Step 2: Fetch all Stats
// 1. Customers
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE Role = 'Customer'")->fetch_assoc()['count'];

// 2. Vehicles
$total_cabs = $conn->query("SELECT COUNT(*) as count FROM vehicles")->fetch_assoc()['count'];

// 3. Drivers
$active_drivers = $conn->query("SELECT COUNT(*) as count FROM drivers")->fetch_assoc()['count'];

// 4. Pending Bookings (THIS WAS MISSING)
$pending_bookings_query = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE Status = 'Pending'");
$pending_bookings = $pending_bookings_query ? $pending_bookings_query->fetch_assoc()['count'] : 0;

// 5. Support Enquiries
$pending_enquiries_query = $conn->query("SELECT COUNT(*) as count FROM enquiries WHERE Status = 'Pending'");
$pending_enquiries = $pending_enquiries_query ? $pending_enquiries_query->fetch_assoc()['count'] : 0;

include '../includes/header.php';
?>

<style>
    .dash-container { margin-top: 40px; font-family: 'Nunito', sans-serif; }
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
    .stat-card { background: #fff; padding: 25px; border-radius: 16px; box-shadow: var(--shadow); text-align: center; border-bottom: 4px solid var(--primary); }
    .stat-card i { font-size: 2rem; color: var(--secondary); margin-bottom: 10px; }
    .stat-card h3 { font-size: 2.2rem; margin: 10px 0; color: #333; }
    .stat-card p { color: #888; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; margin: 0; }
    
    .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
    .menu-item { 
        background: #fff; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); 
        text-decoration: none; color: inherit; transition: 0.3s; display: flex; align-items: center; gap: 20px;
    }
    .menu-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .icon-box { 
        width: 60px; height: 60px; border-radius: 12px; display: flex; 
        justify-content: center; align-items: center; font-size: 1.5rem; color: #fff;
    }
</style>

<div class="container dash-container">
    <h2 class="mb-4">Admin Command Center</h2>

    <div class="stat-grid">
        <div class="stat-card">
            <i class="fa-solid fa-users"></i>
            <h3><?php echo $total_users; ?></h3>
            <p>Customers</p>
        </div>
        <div class="stat-card" style="border-color: var(--secondary);">
            <i class="fa-solid fa-car"></i>
            <h3><?php echo $total_cabs; ?></h3>
            <p>Total Vehicles</p>
        </div>
        <div class="stat-card" style="border-color: #f39c12;">
            <i class="fa-solid fa-id-card"></i>
            <h3><?php echo $active_drivers; ?></h3>
            <p>Active Drivers</p>
        </div>
      <div class="stat-card" style="border-color: #e74c3c;">
            <i class="fa-solid fa-clock"></i>
            <h3><?php echo $pending_enquiries; ?></h3> 
            <p>New Enquiries</p>
        </div>
        <div class="stat-card" style="border-color: #e74c3c;">
            <i class="fa-solid fa-clock"></i>
            <h3><?php echo $pending_bookings; ?></h3>
            <p>Pending Tasks</p>
        </div>
    </div>

    <div class="menu-grid">
        <a href="manage_fleet/cabs.php" class="menu-item">
            <div class="icon-box" style="background: var(--primary);"><i class="fa-solid fa-car-side"></i></div>
            <div>
                <h4 class="mb-1">Manage Vehicles</h4>
                <p class="text-muted mb-0">Add, update, or remove cars from the fleet.</p>
            </div>
        </a>

        <a href="manage_fleet/drivers.php" class="menu-item">
            <div class="icon-box" style="background: var(--secondary);"><i class="fa-solid fa-user-tie"></i></div>
            <div>
                <h4 class="mb-1">Manage Drivers</h4>
                <p class="text-muted mb-0">Update driver info and license details.</p>
            </div>
        </a>

        <a href="marketing/offers.php" class="menu-item">
            <div class="icon-box" style="background: #f39c12;"><i class="fa-solid fa-tags"></i></div>
            <div>
                <h4 class="mb-1">Marketing & Offers</h4>
                <p class="text-muted mb-0">Create promo codes and special deals.</p>
            </div>
        </a>

        <a href="manage_support.php" class="menu-item">
            <div class="icon-box" style="background: #9b59b6;"><i class="fa-solid fa-headset"></i></div>
            <div>
                <h4 class="mb-1">Customer Support Inbox</h4>
                <p class="text-muted mb-0">Read and reply to customer messages.</p>
            </div>
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>