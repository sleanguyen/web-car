<?php
// admin/manage_support.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once '../config/db.php'; 

// Security check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php"); 
    exit();
}

// --- LOGIC SECTION: This is where the unclosed '{' usually happens ---

// 1. Handle Status Toggle
if (isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $current_status = $_GET['current'];
    $new_status = ($current_status == 'Pending') ? 'Resolved' : 'Pending';
    
    $conn->query("UPDATE enquiries SET Status = '$new_status' WHERE EnquiryID = $id");
    header("Location: manage_support.php"); 
    exit();
} // <--- Ensure this bracket is here!

// 2. Handle Delete
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM enquiries WHERE EnquiryID = $id");
    header("Location: manage_support.php"); 
    exit();
} // <--- Ensure this bracket is here!

// 3. Fetch Data
$sql = "SELECT e.*, u.FullName 
        FROM enquiries e 
        JOIN users u ON e.UserID = u.UserID 
        ORDER BY e.CreatedAt DESC";
$result = $conn->query($sql);

include '../includes/header.php';
?>

<div class="container mt-5">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Customer Support Inbox</h2>
        <a href="dashboard.php" class="btn-nav" style="background: var(--secondary);">Back to Dashboard</a>
    </div>

    <table class="table" style="width:100%; border-collapse: collapse; background:#fff; border-radius:8px; box-shadow:var(--shadow);">
        <thead style="background: var(--secondary); color: #fff;">
            <tr>
                <th style="padding:15px; text-align: left;">Date</th>
                <th style="padding:15px; text-align: left;">Customer</th>
                <th style="padding:15px; text-align: left;">Subject</th>
                <th style="padding:15px; text-align: left;">Status</th>
                <th style="padding:15px; text-align: left;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-size: 0.9rem;">
                            <?php echo date('M d, Y', strtotime($row['CreatedAt'])); ?>
                        </td>
                        <td style="padding: 15px; font-weight: 700;">
                            <?php echo htmlspecialchars($row['FullName']); ?>
                        </td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($row['Subject']); ?></td>
                        <td style="padding: 15px;">
                            <?php if($row['Status'] == 'Pending'): ?>
                                <span style="background: #fff7ed; color: #c2410c; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; border: 1px solid #fdba74;">Pending</span>
                            <?php else: ?>
                                <span style="background: #f0fdf4; color: #15803d; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; border: 1px solid #86efac;">Resolved</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px; display: flex; gap: 10px;">
                            <a href="?toggle_id=<?php echo $row['EnquiryID']; ?>&current=<?php echo $row['Status']; ?>" 
                               class="btn-nav" style="background: #3498db; padding: 5px 10px;" title="Toggle Status">
                                <i class="fa-solid fa-check"></i>
                            </a>

                            <a href="?delete_id=<?php echo $row['EnquiryID']; ?>" 
                               class="btn-nav btn-logout" style="padding: 5px 10px;" 
                               onclick="return confirm('Delete this enquiry forever?')" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="padding: 30px; text-align: center; color: #888;">No enquiries found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>