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

// ADD FIELD
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO fields 
    (field_code, field_name, farmer_name, location, size, soil_type, crop_type, irrigation_type, status, notes)
    VALUES (
        '{$_POST['field_code']}',
        '{$_POST['field_name']}',
        '{$_POST['farmer_name']}',
        '{$_POST['location']}',
        '{$_POST['size']}',
        '{$_POST['soil_type']}',
        '{$_POST['crop_type']}',
        '{$_POST['irrigation_type']}',
        '{$_POST['status']}',
        '{$_POST['notes']}'
    )");
    header("Location: field_management.php");
    exit();
}

// DELETE FIELD
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM fields WHERE id=".$_GET['delete']);
    header("Location: field_management.php");
    exit();
}

// FETCH EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM fields WHERE id=".$_GET['edit'])->fetch_assoc();
}

// UPDATE FIELD
if (isset($_POST['update'])) {
    $conn->query("UPDATE fields SET
        field_code='{$_POST['field_code']}',
        field_name='{$_POST['field_name']}',
        farmer_name='{$_POST['farmer_name']}',
        location='{$_POST['location']}',
        size='{$_POST['size']}',
        soil_type='{$_POST['soil_type']}',
        crop_type='{$_POST['crop_type']}',
        irrigation_type='{$_POST['irrigation_type']}',
        status='{$_POST['status']}',
        notes='{$_POST['notes']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: field_management.php");
    exit();
}

// FETCH ALL FIELDS
$result = $conn->query("SELECT * FROM fields ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Field Management</title>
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
.table th{ background:#0d6efd; color:#fff; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white py-3 border-bottom">🌱 Admin Panel</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="Plant Management.php"><i class="bi bi-flower1 me-2"></i>Plant Management</a>
    <a href="field_management.php"><i class="bi bi-geo-alt me-2"></i>Field Management</a>
    <a href="Weather"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
    <a href="Inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="dashboard.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="#"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Field Management</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-geo-alt"></i> <?= $edit ? "Edit Field" : "Add Field" ?>
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">

<div class="row g-3">
<div class="col-md-2">
<input type="text" name="field_code" class="form-control" placeholder="Field Code" required value="<?= $edit ? $editData['field_code'] : '' ?>">
</div>
<div class="col-md-3">
<input type="text" name="field_name" class="form-control" placeholder="Field Name" required value="<?= $edit ? $editData['field_name'] : '' ?>">
</div>
<div class="col-md-3">
<input type="text" name="farmer_name" class="form-control" placeholder="Farmer Name" value="<?= $edit ? $editData['farmer_name'] : '' ?>">
</div>
<div class="col-md-4">
<input type="text" name="location" class="form-control" placeholder="Location" required value="<?= $edit ? $editData['location'] : '' ?>">
</div>
<div class="col-md-2">
<input type="text" name="size" class="form-control" placeholder="Size (acres)" value="<?= $edit ? $editData['size'] : '' ?>">
</div>
<div class="col-md-2">
<input type="text" name="soil_type" class="form-control" placeholder="Soil Type" value="<?= $edit ? $editData['soil_type'] : '' ?>">
</div>
<div class="col-md-2">
<input type="text" name="crop_type" class="form-control" placeholder="Crop Type" value="<?= $edit ? $editData['crop_type'] : '' ?>">
</div>
<div class="col-md-2">
<input type="text" name="irrigation_type" class="form-control" placeholder="Irrigation Type" value="<?= $edit ? $editData['irrigation_type'] : '' ?>">
</div>
<div class="col-md-2">
<select name="status" class="form-control">
    <option value="Active" <?= $edit && $editData['status']=='Active' ? 'selected' : '' ?>>Active</option>
    <option value="Harvested" <?= $edit && $editData['status']=='Harvested' ? 'selected' : '' ?>>Harvested</option>
    <option value="Fallow" <?= $edit && $editData['status']=='Fallow' ? 'selected' : '' ?>>Fallow</option>
</select>
</div>
<div class="col-md-4">
<input type="text" name="notes" class="form-control" placeholder="Notes" value="<?= $edit ? $editData['notes'] : '' ?>">
</div>
</div>

<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Update</button>
<a href="field_management.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Field</button>
<?php endif; ?>
</div>

</form>
</div>
</div>

<!-- FIELDS TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Fields List
</div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Code</th>
<th>Field Name</th>
<th>Farmer</th>
<th>Location</th>
<th>Size</th>
<th>Soil Type</th>
<th>Crop Type</th>
<th>Irrigation</th>
<th>Status</th>
<th>Notes</th>
<th>Date Added</th>
<th>Last Updated</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['field_code'] ?></td>
<td><?= $row['field_name'] ?></td>
<td><?= $row['farmer_name'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['size'] ?></td>
<td><?= $row['soil_type'] ?></td>
<td><?= $row['crop_type'] ?></td>
<td><?= $row['irrigation_type'] ?></td>
<td><?= $row['status'] ?></td>
<td><?= $row['notes'] ?></td>
<td><?= $row['date_added'] ?></td>
<td><?= $row['last_updated'] ?></td>
<td>
<a href="field_management.php?edit=<?= $row['id'] ?>" class="text-success me-2"><i class="bi bi-pencil-square"></i></a>
<a href="field_management.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this field?')" class="text-danger"><i class="bi bi-trash"></i></a>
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
