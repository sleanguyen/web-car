<?php
session_start();
require_once '../../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cab = ['MakeModel' => '', 'RegNumber' => '', 'Color' => '', 'Capacity' => 4, 'IsAvailable' => 1];

if ($id > 0) {
    $res = $conn->query("SELECT * FROM vehicles WHERE VehicleID = $id");
    if ($res && $res->num_rows > 0) {
        $cab = $res->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model = $conn->real_escape_string($_POST['make_model']);
    $reg = $conn->real_escape_string($_POST['reg']);
    $color = $conn->real_escape_string($_POST['color']);
    $cap = (int)$_POST['capacity'];
    $avail = isset($_POST['is_available']) ? 1 : 0;

    if ($id > 0) {
        $sql = "UPDATE vehicles SET MakeModel='$model', RegNumber='$reg', Color='$color', Capacity=$cap, IsAvailable=$avail WHERE VehicleID=$id";
    } else {
        $sql = "INSERT INTO vehicles (MakeModel, RegNumber, Color, Capacity, IsAvailable) VALUES ('$model', '$reg', '$color', $cap, $avail)";
    }

    if ($conn->query($sql)) {
        header("Location: cabs.php");
        exit();
    }
}

include '../../includes/header.php';
?>

<style>
    .form-wrapper {
        max-width: 600px;
        margin: 40px auto;
        background: var(--white);
        padding: 40px;
        border-radius: 16px;
        box-shadow: var(--shadow);
    }
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        font-weight: 700;
        color: var(--secondary);
        margin-bottom: 8px;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: 0.3s;
        background: #f9f9f9;
    }
    .form-control:focus {
        border-color: var(--primary);
        background: var(--white);
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 186, 151, 0.1);
    }
    .btn-save {
        width: 100%;
        padding: 15px;
        background: var(--primary);
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        font-size: 1.1rem;
        transition: 0.3s;
    }
    .btn-save:hover {
        background: #3da885;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 186, 151, 0.3);
    }
    /* Custom Checkbox Styling */
    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px;
        background: var(--light);
        border-radius: 8px;
        margin-top: 10px;
        cursor: pointer;
    }
    .checkbox-container input { transform: scale(1.2); }
</style>

<div class="container">
    <div class="form-wrapper">
        <h2 style="color: var(--secondary); margin-bottom: 10px;">
            <i class="fa-solid fa-car" style="color: var(--primary);"></i>
            <?php echo $id ? 'Edit Fleet Vehicle' : 'Add New Vehicle'; ?>
        </h2>
        <p style="color: #666; margin-bottom: 30px;">Manage vehicle specifications and availability status.</p>

        <form method="POST">
            <div class="form-group">
                <label>Make & Model</label>
                <input type="text" name="make_model" class="form-control" 
                       placeholder="e.g. Toyota Prius" value="<?php echo htmlspecialchars($cab['MakeModel']); ?>" required>
            </div>

            <div class="form-group">
                <label>Registration Number</label>
                <input type="text" name="reg" class="form-control" 
                       placeholder="e.g. AB12 CDE" value="<?php echo htmlspecialchars($cab['RegNumber']); ?>" required>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Color</label>
                    <input type="text" name="color" class="form-control" 
                           placeholder="e.g. Silver" value="<?php echo htmlspecialchars($cab['Color']); ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Capacity (Seats)</label>
                    <input type="number" name="capacity" class="form-control" 
                           min="1" max="15" value="<?php echo $cab['Capacity']; ?>">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label class="checkbox-container">
                    <input type="checkbox" name="is_available" <?php echo $cab['IsAvailable'] ? 'checked' : ''; ?>>
                    <span style="font-weight: 600; color: var(--secondary);">Mark as Available for Hire</span>
                </label>
            </div>

            <button type="submit" class="btn-save">Save Vehicle</button>
            
            <a href="cabs.php" style="display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 0.95rem;">
                <i class="fa-solid fa-arrow-left"></i> Cancel and Go Back
            </a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>