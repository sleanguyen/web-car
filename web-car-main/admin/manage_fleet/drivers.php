<?php
session_start();
require_once '../../config/db.php';

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM drivers WHERE DriverID = $id");
    header("Location: drivers.php?msg=Driver+Removed");
    exit();
}

$query = $conn->query("SELECT * FROM drivers ORDER BY DriverID DESC");

include '../../includes/header.php'; 
?>

<div class="container" style="margin-top: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: var(--secondary); font-weight: 800;">
            <i class="fa-solid fa-id-card" style="color: var(--primary);"></i> Driver Directory
        </h2>
        
        <a href="edit_driver.php" class="btn-nav" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-user-plus"></i> Add New Driver
        </a>
    </div>

    <div style="background: var(--white); border-radius: 16px; box-shadow: var(--shadow); padding: 25px; border: none;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid var(--light); color: var(--secondary);">
                    <th style="padding: 15px;">ID</th>
                    <th style="padding: 15px;">Full Name</th>
                    <th style="padding: 15px;">Phone Number</th>
                    <th style="padding: 15px;">License Number</th>
                    <th style="padding: 15px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $query->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #f1f1f1; transition: 0.3s;" onmouseover="this.style.background='#fcfdfd'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 15px; color: #888;">#<?php echo $row['DriverID']; ?></td>
                    <td style="padding: 15px; color: var(--secondary);">
                        <strong><?php echo htmlspecialchars($row['FullName']); ?></strong>
                    </td>
                    <td style="padding: 15px;"><?php echo htmlspecialchars($row['PhoneNumber']); ?></td>
                    <td style="padding: 15px;">
                        <span class="tag" style="font-family: monospace; font-size: 0.9rem;">
                            <?php echo htmlspecialchars($row['LicenseNumber']); ?>
                        </span>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="edit_driver.php?id=<?php echo $row['DriverID']; ?>" style="color: var(--primary); margin-right: 15px; font-size: 1.1rem;" title="Edit Driver">
                            <i class="fa-solid fa-user-pen"></i>
                        </a>
                        <a href="drivers.php?delete=<?php echo $row['DriverID']; ?>" 
                           onclick="return confirm('Remove this driver from the system?')" 
                           style="color: #e74c3c; font-size: 1.1rem;" title="Delete Driver">
                            <i class="fa-solid fa-user-minus"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if($query->num_rows == 0): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #888;">
                            <i class="fa-solid fa-circle-info" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                            No drivers found in the fleet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>