<?php
session_start();
require_once '../../config/db.php';

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM vehicles WHERE VehicleID = $id");
    header("Location: cabs.php?msg=Deleted");
}

$query = $conn->query("SELECT * FROM vehicles ORDER BY VehicleID DESC");

include '../../includes/header.php'; 
?>

<div class="container" style="margin-top: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2><i class="fa-solid fa-car"></i> Manage Fleet</h2>
        <a href="edit_cab.php" class="btn-submit" style="width: auto; padding: 10px 20px; text-decoration: none;">+ Add New Vehicle</a>
    </div>

    <div class="support-wrapper" style="max-width: 100%; padding: 20px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #eee;">
                    <th style="padding: 12px;">ID</th>
                    <th>Vehicle Details</th>
                    <th>Registration</th>
                    <th>Capacity</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $query->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;">#<?php echo $row['VehicleID']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($row['MakeModel']); ?></strong><br>
                        <small style="color: #666;"><?php echo htmlspecialchars($row['Color']); ?></small>
                    </td>
                    <td><code><?php echo htmlspecialchars($row['RegNumber']); ?></code></td>
                    <td><?php echo $row['Capacity']; ?> Seats</td>
                    <td>
                        <?php if($row['IsAvailable']): ?>
                            <span style="color: #27ae60; font-weight: bold;"><i class="fa-solid fa-circle-check"></i> Available</span>
                        <?php else: ?>
                            <span style="color: #e74c3c; font-weight: bold;"><i class="fa-solid fa-circle-xmark"></i> Busy</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="edit_cab.php?id=<?php echo $row['VehicleID']; ?>" style="color: #3498db; margin-right: 15px;"><i class="fa-solid fa-pen"></i></a>
                        <a href="cabs.php?delete=<?php echo $row['VehicleID']; ?>" onclick="return confirm('Delete this vehicle?')" style="color: #e74c3c;"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>