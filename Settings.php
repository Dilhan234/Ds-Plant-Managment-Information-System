<?php
// DATABASE CONNECTION
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "ds plant managment information system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// FETCH SYSTEM SETTINGS (Assuming one row in 'settings' table)
$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();

// UPDATE SETTINGS
if (isset($_POST['update'])) {
    $system_name = $_POST['system_name'];
    $admin_email = $_POST['admin_email'];
    $notification_email = $_POST['notification_email'];
    $timezone = $_POST['timezone'];

    // Check if settings row exists
    if ($settings) {
        $conn->query("UPDATE settings SET 
            system_name='$system_name',
            admin_email='$admin_email',
            notification_email='$notification_email',
            timezone='$timezone'
            WHERE id=".$settings['id']
        );
    } else {
        $conn->query("INSERT INTO settings (system_name, admin_email, notification_email, timezone)
        VALUES ('$system_name','$admin_email','$notification_email','$timezone')");
    }
    header("Location: settings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Settings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{ background:#f4f6f9; font-family: Arial, sans-serif; }
.sidebar{
    width:250px;
    min-height:100vh;
    background:#0d6efd;
    position:fixed;
}
.sidebar a{
    color:#fff;
    padding:12px 20px;
    display:block;
    text-decoration:none;
}
.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}
.content{
    margin-left:250px;
    padding:20px;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white py-3 border-bottom">🌱 Admin Panel</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="Plant Management.php"><i class="bi bi-flower1 me-2"></i>Plant Management</a>
    <a href="Field Management.php"><i class="bi bi-geo-alt me-2"></i>Field Management</a>
    <a href="Weather.php"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
    <a href="Inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="report.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">System Settings</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- SETTINGS FORM -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-gear"></i> Update System Settings
</div>
<div class="card-body">
<form method="post">
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">System Name</label>
        <input type="text" name="system_name" class="form-control" required
        value="<?= $settings['system_name'] ?? '' ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Admin Email</label>
        <input type="email" name="admin_email" class="form-control" required
        value="<?= $settings['admin_email'] ?? '' ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Notification Email</label>
        <input type="email" name="notification_email" class="form-control" required
        value="<?= $settings['notification_email'] ?? '' ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Timezone</label>
        <select name="timezone" class="form-control" required>
            <?php
            $zones = timezone_identifiers_list();
            foreach($zones as $zone){
                // Preselect Sri Lanka
                $selected = ($settings['timezone'] ?? 'Asia/Colombo') == $zone ? 'selected' : '';
                echo "<option value='$zone' $selected>$zone</option>";
            }
            ?>
        </select>
    </div>
</div>

<div class="mt-3">
<button name="update" class="btn btn-primary"><i class="bi bi-save"></i> Save Settings</button>
</div>

</form>
</div>
</div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
