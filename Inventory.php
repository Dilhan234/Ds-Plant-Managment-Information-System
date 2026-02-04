<?php
date_default_timezone_set("Asia/Colombo"); // Sri Lanka time

// DATABASE CONNECTION
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "ds plant managment information system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// ADD INVENTORY ITEM
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO inventory (item_name, category, supplier, quantity, unit, unit_price, purchase_date, expiry_date, description)
    VALUES (
        '{$_POST['item_name']}',
        '{$_POST['category']}',
        '{$_POST['supplier']}',
        '{$_POST['quantity']}',
        '{$_POST['unit']}',
        '{$_POST['unit_price']}',
        '{$_POST['purchase_date']}',
        '{$_POST['expiry_date']}',
        '{$_POST['description']}'
    )");
    header("Location: inventory.php");
    exit();
}

// DELETE ITEM
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM inventory WHERE id=".$_GET['delete']);
    header("Location: inventory.php");
    exit();
}

// FETCH EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $editData = $conn->query("SELECT * FROM inventory WHERE id=".$_GET['edit'])->fetch_assoc();
}

// UPDATE ITEM
if (isset($_POST['update'])) {
    $conn->query("UPDATE inventory SET
        item_name='{$_POST['item_name']}',
        category='{$_POST['category']}',
        supplier='{$_POST['supplier']}',
        quantity='{$_POST['quantity']}',
        unit='{$_POST['unit']}',
        unit_price='{$_POST['unit_price']}',
        purchase_date='{$_POST['purchase_date']}',
        expiry_date='{$_POST['expiry_date']}',
        description='{$_POST['description']}'
        WHERE id={$_POST['id']}"
    );
    header("Location: inventory.php");
    exit();
}

// FETCH ALL INVENTORY ITEMS
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM inventory WHERE item_name LIKE '%$search%' OR category LIKE '%$search%' ORDER BY id DESC");
} else {
    $result = $conn->query("SELECT * FROM inventory ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Plant Management | Inventory</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{ background:#f4f6f9; font-family: Arial, sans-serif; }
.sidebar{ width:250px; min-height:100vh; background:#0d6efd; position:fixed; }
.sidebar a{ color:#fff; padding:12px 20px; display:block; text-decoration:none; }
.sidebar a:hover{ background:rgba(255,255,255,0.2); }
.content{ margin-left:250px; padding:20px; }
.table th{ background:#0d6efd; color:#fff; }
.low-stock{ background:#f8d7da !important; }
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
    <a href="inventory.php"><i class="bi bi-box-seam me-2"></i>Inventory</a>
    <a href="farmers.php"><i class="bi bi-people me-2"></i>Farmers</a>
    <a href="dashboard.php"><i class="bi bi-file-earmark-text me-2"></i>Reports</a>
    <a href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Inventory Management</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- SEARCH -->
<form method="get" class="mb-3">
<div class="input-group">
<input type="text" class="form-control" name="search" placeholder="Search by name or category" value="<?= $search ?>">
<button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
</div>
</form>

<!-- ADD / EDIT FORM -->
<div class="card shadow-sm mb-4">
<div class="card-header fw-bold">
<i class="bi bi-plus-square"></i> <?= $edit ? "Edit Item" : "Add Inventory Item" ?>
</div>
<div class="card-body">
<form method="post">
<input type="hidden" name="id" value="<?= $edit ? $editData['id'] : '' ?>">

<div class="row g-3">
<div class="col-md-4"><input type="text" name="item_name" class="form-control" placeholder="Item Name" required value="<?= $edit ? $editData['item_name'] : '' ?>"></div>
<div class="col-md-3"><input type="text" name="category" class="form-control" placeholder="Category" value="<?= $edit ? $editData['category'] : '' ?>"></div>
<div class="col-md-3"><input type="text" name="supplier" class="form-control" placeholder="Supplier" value="<?= $edit ? $editData['supplier'] : '' ?>"></div>
<div class="col-md-2"><input type="number" name="quantity" class="form-control" placeholder="Quantity" required value="<?= $edit ? $editData['quantity'] : '' ?>"></div>
<div class="col-md-2"><input type="text" name="unit" class="form-control" placeholder="Unit" value="<?= $edit ? $editData['unit'] : '' ?>"></div>
<div class="col-md-2"><input type="number" step="0.01" name="unit_price" class="form-control" placeholder="Unit Price" value="<?= $edit ? $editData['unit_price'] : '' ?>"></div>
<div class="col-md-3"><input type="date" name="purchase_date" class="form-control" value="<?= $edit ? $editData['purchase_date'] : '' ?>"></div>
<div class="col-md-3"><input type="date" name="expiry_date" class="form-control" value="<?= $edit ? $editData['expiry_date'] : '' ?>"></div>
<div class="col-md-12"><input type="text" name="description" class="form-control" placeholder="Description" value="<?= $edit ? $editData['description'] : '' ?>"></div>
</div>

<div class="mt-3">
<?php if($edit): ?>
<button name="update" class="btn btn-success"><i class="bi bi-arrow-repeat"></i> Update</button>
<a href="inventory.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button name="add" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Item</button>
<?php endif; ?>
</div>
</form>
</div>
</div>

<!-- INVENTORY TABLE -->
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-table"></i> Inventory List
</div>
<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Item Name</th>
<th>Category</th>
<th>Supplier</th>
<th>Quantity</th>
<th>Unit</th>
<th>Unit Price</th>
<th>Total Value</th>
<th>Purchase Date</th>
<th>Expiry Date</th>
<th>Description</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($row=$result->fetch_assoc()): ?>
<tr class="<?= ($row['quantity']<10) ? 'low-stock' : '' ?>">
<td><?= $i++ ?></td>
<td><?= $row['item_name'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['supplier'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['unit'] ?></td>
<td><?= $row['unit_price'] ?></td>
<td><?= number_format($row['quantity'] * $row['unit_price'],2) ?></td>
<td><?= $row['purchase_date'] ?></td>
<td><?= $row['expiry_date'] ?></td>
<td><?= $row['description'] ?></td>
<td>
<a href="inventory.php?edit=<?= $row['id'] ?>" class="text-success me-2"><i class="bi bi-pencil-square"></i></a>
<a href="inventory.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?')" class="text-danger"><i class="bi bi-trash"></i></a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
