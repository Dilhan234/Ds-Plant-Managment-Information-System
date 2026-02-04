<?php
// DATABASE CONNECTION
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "ds plant managment information system";

$conn = new mysqli($host, $user, $pass, $db,);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ADD FARMER
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO farmers (name, age, gender, phone, address, email)
    VALUES (
        '{$_POST['name']}',
        '{$_POST['age']}',
        '{$_POST['gender']}',
        '{$_POST['phone']}',
        '{$_POST['address']}',
        '{$_POST['email']}'
    )");
    header("Location: farmers.php");
    exit();
}

// DELETE FARMER
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM farmers WHERE id=".$_GET['delete']);
    header("Location: farmers.php");
    exit();
}

// FETCH EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM farmers WHERE id=".$_GET['edit'])->fetch_assoc();
}

// UPDATE FARMER
if (isset($_POST['update'])) {
    $conn->query("UPDATE farmers SET
        name='{$_POST['name']}',
        age='{$_POST['age']}',
        gender='{$_POST['gender']}',
        phone='{$_POST['phone']}',
        address='{$_POST['address']}',
        email='{$_POST['email']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: farmers.php");
    exit();
}

// FETCH ALL FARMERS
$result = $conn->query("SELECT * FROM farmers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Farmers</title>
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
    <a href="Field Management.php"><i class="bi bi-geo-alt me-2"></i>Field Management</a>
    <a href="Weather.php"><i class="bi bi-cloud-rain me-2"></i>Weather</a>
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
    <span class="navbar-brand fw-bold">Farmers Management</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-person-plus"></i> <?= $edit ? "Edit Farmer" : "Add Farmer" ?>
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">

<div class="row g-3">
<div class="col-md-4">
<input type="text" name="name" class="form-control" placeholder="Name" required value="<?= $edit ? $editData['name'] : '' ?>">
</div>
<div class="col-md-2">
<input type="number" name="age" class="form-control" placeholder="Age" required value="<?= $edit ? $editData['age'] : '' ?>">
</div>
<div class="col-md-2">
<select name="gender" class="form-control" required>
    <option value="">Gender</option>
    <option value="Male" <?= $edit && $editData['gender']=='Male' ? 'selected' : '' ?>>Male</option>
    <option value="Female" <?= $edit && $editData['gender']=='Female' ? 'selected' : '' ?>>Female</option>
</select>
</div>
<div class="col-md-4">
<input type="text" name="phone" class="form-control" placeholder="Phone" required value="<?= $edit ? $editData['phone'] : '' ?>">
</div>
<div class="col-md-6">
<input type="text" name="address" class="form-control" placeholder="Address" value="<?= $edit ? $editData['address'] : '' ?>">
</div>
<div class="col-md-6">
<input type="email" name="email" class="form-control" placeholder="Email" value="<?= $edit ? $editData['email'] : '' ?>">
</div>
</div>

<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Update</button>
<a href="farmers.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Farmer</button>
<?php endif; ?>
</div>

</form>
</div>
</div>

<!-- FARMERS TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Farmers List
</div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Phone</th>
<th>Address</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['age'] ?></td>
<td><?= $row['gender'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['address'] ?></td>
<td><?= $row['email'] ?></td>
<td>
<a href="farmers.php?edit=<?= $row['id'] ?>" class="text-success me-2"><i class="bi bi-pencil-square"></i></a>
<a href="farmers.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this farmer?')" class="text-danger"><i class="bi bi-trash"></i></a>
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
