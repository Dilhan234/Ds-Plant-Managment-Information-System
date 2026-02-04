<?php
date_default_timezone_set("Asia/Colombo"); // Sri Lanka timezone

// DATABASE CONNECTION
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "ds plant managment information system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ADD WEATHER
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO weather (date, location, temperature, humidity, rainfall, condition, time_of_day, notes)
    VALUES (
        '{$_POST['date']}',
        '{$_POST['location']}',
        '{$_POST['temperature']}',
        '{$_POST['humidity']}',
        '{$_POST['rainfall']}',
        '{$_POST['condition']}',
        '{$_POST['time_of_day']}',
        '{$_POST['notes']}'
    )");
    header("Location: weather.php");
    exit();
}

// DELETE WEATHER
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM weather WHERE id=".$_GET['delete']);
    header("Location: weather.php");
    exit();
}

// FETCH EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM weather WHERE id=".$_GET['edit'])->fetch_assoc();
}

// UPDATE WEATHER
if (isset($_POST['update'])) {
    $conn->query("UPDATE weather SET
        date='{$_POST['date']}',
        location='{$_POST['location']}',
        temperature='{$_POST['temperature']}',
        humidity='{$_POST['humidity']}',
        rainfall='{$_POST['rainfall']}',
        condition='{$_POST['condition']}',
        time_of_day='{$_POST['time_of_day']}',
        notes='{$_POST['notes']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: weather.php");
    exit();
}

// FETCH ALL WEATHER RECORDS
$result = $conn->query("SELECT * FROM weather ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Weather</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
.table th{ background:#0d6efd; color:#fff; }
.badge-condition {
    font-size:0.9rem;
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
    <a href="weather.php"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
    <a href="Inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="report.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="Settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Weather Management</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-cloud-plus"></i> <?= $edit ? "Edit Weather" : "Add Weather" ?>
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">
<div class="row g-3">
<div class="col-md-3">
<input type="date" name="date" class="form-control" required value="<?= $edit ? $editData['date'] : '' ?>">
</div>
<div class="col-md-3">
<input type="text" name="location" class="form-control" placeholder="Location" required value="<?= $edit ? $editData['location'] : '' ?>">
</div>
<div class="col-md-2">
<input type="number" name="temperature" class="form-control" placeholder="Temperature (°C)" required value="<?= $edit ? $editData['temperature'] : '' ?>">
</div>
<div class="col-md-2">
<input type="number" name="humidity" class="form-control" placeholder="Humidity (%)" required value="<?= $edit ? $editData['humidity'] : '' ?>">
</div>
<div class="col-md-2">
<input type="number" name="rainfall" class="form-control" placeholder="Rainfall (mm)" value="<?= $edit ? $editData['rainfall'] : '' ?>">
</div>
<div class="col-md-3">
<select name="condition" class="form-control" required>
    <option value="">Condition</option>
    <option value="Sunny" <?= $edit && $editData['condition']=='Sunny'?'selected':'' ?>>Sunny</option>
    <option value="Cloudy" <?= $edit && $editData['condition']=='Cloudy'?'selected':'' ?>>Cloudy</option>
    <option value="Rainy" <?= $edit && $editData['condition']=='Rainy'?'selected':'' ?>>Rainy</option>
    <option value="Stormy" <?= $edit && $editData['condition']=='Stormy'?'selected':'' ?>>Stormy</option>
    <option value="Foggy" <?= $edit && $editData['condition']=='Foggy'?'selected':'' ?>>Foggy</option>
</select>
</div>
<div class="col-md-3">
<select name="time_of_day" class="form-control" required>
    <option value="">Time of Day</option>
    <option value="Morning" <?= $edit && $editData['time_of_day']=='Morning'?'selected':'' ?>>Morning</option>
    <option value="Afternoon" <?= $edit && $editData['time_of_day']=='Afternoon'?'selected':'' ?>>Afternoon</option>
    <option value="Evening" <?= $edit && $editData['time_of_day']=='Evening'?'selected':'' ?>>Evening</option>
    <option value="Night" <?= $edit && $editData['time_of_day']=='Night'?'selected':'' ?>>Night</option>
</select>
</div>
<div class="col-md-6">
<input type="text" name="notes" class="form-control" placeholder="Notes" value="<?= $edit ? $editData['notes'] : '' ?>">
</div>
</div>
<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Update</button>
<a href="weather.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Weather</button>
<?php endif; ?>
</div>
</form>
</div>
</div>

<!-- WEATHER TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Weather Records
</div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Date</th>
<th>Location</th>
<th>Temp (°C)</th>
<th>Humidity (%)</th>
<th>Rainfall (mm)</th>
<th>Condition</th>
<th>Time of Day</th>
<th>Notes</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['date'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['temperature'] ?></td>
<td><?= $row['humidity'] ?></td>
<td><?= $row['rainfall'] ?></td>
<td>
<?php 
$cond = $row['condition'];
$badge = 'bg-info';
if($cond=='Sunny') $badge='bg-warning';
elseif($cond=='Rainy') $badge='bg-primary';
elseif($cond=='Stormy') $badge='bg-danger';
echo "<span class='badge $badge badge-condition'>$cond</span>";
?>
</td>
<td><?= $row['time_of_day'] ?></td>
<td><?= $row['notes'] ?></td>
<td>
<a href="weather.php?edit=<?= $row['id'] ?>" class="text-success me-2"><i class="bi bi-pencil-square"></i></a>
<a href="weather.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="text-danger"><i class="bi bi-trash"></i></a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
