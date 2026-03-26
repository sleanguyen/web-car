<?php
session_start();
require_once '../../config/db.php';

// --- YOUR EXISTING PHP LOGIC ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$driver = ['FullName' => '', 'PhoneNumber' => '', 'LicenseNumber' => ''];

if ($id > 0) {
    $res = $conn->query("SELECT * FROM drivers WHERE DriverID = $id");
    if ($res && $res->num_rows > 0) {
        $driver = $res->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['fullname']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $license = $conn->real_escape_string($_POST['license']);

    if ($id > 0) {
        $sql = "UPDATE drivers SET FullName='$name', PhoneNumber='$phone', LicenseNumber='$license' WHERE DriverID=$id";
    } else {
        $sql = "INSERT INTO drivers (FullName, PhoneNumber, LicenseNumber) VALUES ('$name', '$phone', '$license')";
    }

    if ($conn->query($sql)) {
        header("Location: drivers.php");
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
    .form-group { margin-bottom: 25px; }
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
        margin-top: 10px;
    }
    .btn-save:hover {
        background: #3da885;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 186, 151, 0.3);
    }
    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #888;
        text-decoration: none;
        font-size: 0.95rem;
        transition: 0.3s;
    }
    .btn-cancel:hover { color: var(--secondary); font-weight: 600; }
</style>

<div class="container">
    <div class="form-wrapper">
        <h2 style="color: var(--secondary); margin-bottom: 10px;">
            <i class="fa-solid fa-user-plus" style="color: var(--primary);"></i>
            <?php echo $id > 0 ? 'Update Driver Profile' : 'Register New Driver'; ?>
        </h2>
        <p style="color: #666; margin-bottom: 30px;">Ensure all contact details are accurate for booking assignments.</p>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control"
                       value="<?php echo htmlspecialchars($driver['FullName']); ?>" placeholder="e.g. John Doe" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" class="form-control"
                       value="<?php echo htmlspecialchars($driver['PhoneNumber']); ?>" placeholder="e.g. +44 7700 900000" required>
            </div>

            <div class="form-group">
                <label>Driving License Number</label>
                <input type="text" name="license" class="form-control"
                       value="<?php echo htmlspecialchars($driver['LicenseNumber']); ?>" placeholder="e.g. ABCDE123456" required>
            </div>

            <button type="submit" class="btn-save">Save Driver Details</button>
            <a href="drivers.php" class="btn-cancel">Cancel and Return</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>