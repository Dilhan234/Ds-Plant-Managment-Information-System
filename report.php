<?php
// DATABASE CONNECTION
$conn = new mysqli("localhost:3307", "root", "", "ds plant managment information system");
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ADD REPORT */
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO reports (crop_name, field_name, farmer_name, season, yield_amount, report_date)
    VALUES (
        '{$_POST['crop_name']}',
        '{$_POST['field_name']}',
        '{$_POST['farmer_name']}',
        '{$_POST['season']}',
        '{$_POST['yield_amount']}',
        '{$_POST['report_date']}'
    )");
    header("Location: report.php");
}

/* DELETE REPORT */
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM reports WHERE id=".$_GET['delete']);
    header("Location: report.php");
}

/* FETCH EDIT DATA */
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM reports WHERE id=".$_GET['edit'])->fetch_assoc();
}

/* UPDATE REPORT */
if (isset($_POST['update'])) {
    $conn->query("UPDATE reports SET
        crop_name='{$_POST['crop_name']}',
        field_name='{$_POST['field_name']}',
        farmer_name='{$_POST['farmer_name']}',
        season='{$_POST['season']}',
        yield_amount='{$_POST['yield_amount']}',
        report_date='{$_POST['report_date']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: report.php");
}

/* FETCH ALL REPORTS */
$result = $conn->query("SELECT * FROM reports ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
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
    <a href="Field Management.php"><i class="bi bi-geo-alt me-2"></i>Field Management</a>
    <a href="Weather.php"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
    <a href="Inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="Farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="report.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="Settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Admin Dashboard</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- REPORT CRUD SECTION -->
<div class="container">

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-file-earmark-text"></i>
<?= $edit ? "Edit Report" : "Add Report" ?>
</div>

<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">

<div class="row g-3">
<div class="col-md-4">
<input type="text" name="crop_name" class="form-control" placeholder="Crop Name" required
value="<?= $edit ? $editData['crop_name'] : '' ?>">
</div>

<div class="col-md-4">
<input type="text" name="field_name" class="form-control" placeholder="Field Name" required
value="<?= $edit ? $editData['field_name'] : '' ?>">
</div>

<div class="col-md-4">
<input type="text" name="farmer_name" class="form-control" placeholder="Farmer Name" required
value="<?= $edit ? $editData['farmer_name'] : '' ?>">
</div>

<div class="col-md-4">
<input type="text" name="season" class="form-control" placeholder="Season"
value="<?= $edit ? $editData['season'] : '' ?>">
</div>

<div class="col-md-4">
<input type="text" name="yield_amount" class="form-control" placeholder="Yield Amount"
value="<?= $edit ? $editData['yield_amount'] : '' ?>">
</div>

<div class="col-md-4">
<input type="date" name="report_date" class="form-control"
value="<?= $edit ? $editData['report_date'] : '' ?>">
</div>
</div>

<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success">
<i class="bi bi-arrow-repeat"></i> Update
</button>
<a href="report.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary">
<i class="bi bi-plus-circle"></i> Add Report
</button>
<?php endif; ?>
</div>

</form>
</div>
</div>

<!-- REPORT TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Report List
</div>

<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Crop</th>
<th>Field</th>
<th>Farmer</th>
<th>Season</th>
<th>Yield</th>
<th>Date</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['crop_name'] ?></td>
<td><?= $row['field_name'] ?></td>
<td><?= $row['farmer_name'] ?></td>
<td><?= $row['season'] ?></td>
<td><?= $row['yield_amount'] ?></td>
<td><?= $row['report_date'] ?></td>
<td>
<a href="report.php?edit=<?= $row['id'] ?>" class="text-success me-2">
<i class="bi bi-pencil-square"></i>
</a>
<a href="report.php?delete=<?= $row['id'] ?>"
onclick="return confirm('Are you sure you want to delete this report?')"
class="text-danger">
<i class="bi bi-trash"></i>
</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
