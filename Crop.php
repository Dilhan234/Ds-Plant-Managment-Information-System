<?php
include "db.php";

$search = $_GET['search'] ?? '';

// Handle Delete
if(isset($_GET['delete'])){
    $del_id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM plant_growth_stages WHERE id=$del_id");
    header("Location: growth_stages_view_delete.php");
}

// Fetch all with optional search
$query = "SELECT * FROM plant_growth_stages WHERE 1";
if($search != ''){
    $query .= " AND (plant_name LIKE '%$search%' OR stage_name LIKE '%$search%')";
}
$stages = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Crop & Plant Growth Stages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:#f4f7fb; }
.card { border-radius: 15px; margin-bottom: 20px; }
.table-hover tbody tr:hover { background-color: #e8f5e9; }
.stage-img { width:60px; height:60px; object-fit:cover; border-radius:50%; }
</style>
</head>
<body>
<div class="container py-5">

<div class="text-center mb-4">
    <h2 class="text-success"><i class="bi bi-graph-up"></i> Crop & Plant Growth Stages</h2>
    <p class="text-muted">View and manage records (Delete only)</p>
</div>

<!-- Search -->
<form method="GET" class="mb-4 row g-3">
    <div class="col-md-10">
        <input type="text" name="search" class="form-control" placeholder="Search by Plant or Stage" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2 text-end">
        <button class="btn btn-success"><i class="bi bi-search"></i> Search</button>
        <a href="growth_stages_view_delete.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Reset</a>
    </div>
</form>

<!-- Table -->
<div class="card p-4">
<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="table-success">
<tr>
<th>#</th>
<th>Plant</th>
<th>Stage</th>
<th>Duration</th>
<th>Image</th>
<th>Description</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($stages)>0): ?>
<?php while($row=mysqli_fetch_assoc($stages)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['plant_name'] ?></td>
<td><?= $row['stage_name'] ?></td>
<td><?= $row['duration'] ?></td>
<td><img src="<?= $row['image_url'] ?>" class="stage-img" alt=""></td>
<td><?= $row['description'] ?></td>
<td>
<a href="growth_stages_view_delete.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?')">
<i class="bi bi-trash"></i>
</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="7" class="text-center">No records found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
