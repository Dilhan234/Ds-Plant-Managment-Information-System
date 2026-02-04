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

// ADD PLANT
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO plants (plant_name, plant_type, variety, season, description)
    VALUES (
        '{$_POST['plant_name']}',
        '{$_POST['plant_type']}',
        '{$_POST['variety']}',
        '{$_POST['season']}',
        '{$_POST['description']}'
    )");
    header("Location: plant_management.php");
    exit();
}

// DELETE PLANT
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM plants WHERE id=".$_GET['delete']);
    header("Location: plant_management.php");
    exit();
}

// FETCH EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM plants WHERE id=".$_GET['edit'])->fetch_assoc();
}

// UPDATE PLANT
if (isset($_POST['update'])) {
    $conn->query("UPDATE plants SET
        plant_name='{$_POST['plant_name']}',
        plant_type='{$_POST['plant_type']}',
        variety='{$_POST['variety']}',
        season='{$_POST['season']}',
        description='{$_POST['description']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: plant_management.php");
    exit();
}

// FETCH ALL PLANTS
$result = $conn->query("SELECT * FROM plants ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Plant Management System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f4f6f9; font-family: Arial, sans-serif; }
.sidebar { width:250px; min-height:100vh; background:#0d6efd; position:fixed; }
.sidebar a { color:#fff; padding:12px 20px; display:block; text-decoration:none; }
.sidebar a:hover { background:rgba(255,255,255,0.2); }
.content { margin-left:250px; padding:20px; }
.table th { background:#0d6efd; color:#fff; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white py-3 border-bottom">🌱 Admin Panel</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="plant_management.php"><i class="bi bi-flower1 me-2"></i>Plant Management</a>
    <a href="field_management.php"><i class="bi bi-geo-alt me-2"></i>Field Management</a>
    <a href="weather.php"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
    <a href="inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="dashboard.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Plant Management</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-flower1"></i> <?= $edit ? "Edit Plant" : "Add Plant" ?>
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">

<div class="row g-3">
<div class="col-md-4">
<input type="text" name="plant_name" class="form-control" placeholder="Plant Name" required value="<?= $edit ? $editData['plant_name'] : '' ?>">
</div>
<div class="col-md-4">
<input type="text" name="plant_type" class="form-control" placeholder="Plant Type" value="<?= $edit ? $editData['plant_type'] : '' ?>">
</div>
<div class="col-md-4">
<input type="text" name="variety" class="form-control" placeholder="Variety" value="<?= $edit ? $editData['variety'] : '' ?>">
</div>
<div class="col-md-4">
<input type="text" name="season" class="form-control" placeholder="Season" value="<?= $edit ? $editData['season'] : '' ?>">
</div>
<div class="col-md-8">
<input type="text" name="description" class="form-control" placeholder="Description" value="<?= $edit ? $editData['description'] : '' ?>">
</div>
</div>

<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Update</button>
<a href="plant_management.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Plant</button>
<?php endif; ?>
</div>

</form>
</div>
</div>

<!-- PLANTS TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Plants List
</div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Plant Name</th>
<th>Plant Type</th>
<th>Variety</th>
<th>Season</th>
<th>Description</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['plant_name'] ?></td>
<td><?= $row['plant_type'] ?></td>
<td><?= $row['variety'] ?></td>
<td><?= $row['season'] ?></td>
<td><?= $row['description'] ?></td>
<td>
<a href="plant_management.php?edit=<?= $row['id'] ?>" class="text-success me-2"><i class="bi bi-pencil-square"></i></a>
<a href="plant_management.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this plant?')" class="text-danger"><i class="bi bi-trash"></i></a>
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
