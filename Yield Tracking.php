<?php
include "db.php";

$search = $_GET['search'] ?? '';
$safe = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM yield_tracking_reports 
        WHERE plant_name LIKE '%$safe%' OR crop_type LIKE '%$safe%'
        ORDER BY harvested_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Yield Tracking & Reports</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f4f7fb}
.section-title{color:#2e7d32;font-weight:700}
.card{border-radius:15px}
.table-hover tbody tr:hover{background:#e8f5e9}
img.yield-img{width:60px;height:60px;object-fit:cover;border-radius:8px}
@media print{
    body *{visibility:hidden}
    .print-area, .print-area *{visibility:visible}
    .print-area{position:absolute;top:0;left:0;width:100%}
    .no-print{display:none!important}
}
</style>
</head>
<body>
<div class="container py-5 no-print">

<!-- TITLE -->
<div class="text-center mb-4">
<h2 class="section-title"><i class="bi bi-bar-chart-line"></i> Yield Tracking & Reports</h2>
<p class="text-muted">Monitor crop yields and generate performance reports</p>
</div>

<!-- SEARCH -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-9">
        <input type="text" name="search" class="form-control" placeholder="Search by Plant or Crop Type" value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3 text-end">
        <button class="btn btn-success"><i class="bi bi-search"></i> Search</button>
        <a href="yield_tracking_view.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Reset</a>
    </div>
</form>

<!-- TABLE -->
<div class="card p-4 shadow-sm">
<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead class="table-success text-center">
<tr>
<th>Plant</th>
<th>Crop Type</th>
<th>Season</th>
<th>Field Area (ha)</th>
<th>Yield (kg)</th>
<th>Quality</th>
<th>Harvest Date</th>
<th>View</th>
</tr>
</thead>
<tbody>
<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr class="text-center">
            <td><?= $row['plant_name'] ?></td>
            <td><?= $row['crop_type'] ?></td>
            <td><?= $row['season'] ?></td>
            <td><?= $row['field_area'] ?></td>
            <td><?= $row['yield_quantity'] ?></td>
            <td><?= $row['quality_grade'] ?></td>
            <td><?= $row['harvested_date'] ?></td>
            <td>
                <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#view<?= $row['id'] ?>">
                    <i class="bi bi-eye"></i>
                </button>
            </td>
        </tr>

        <!-- VIEW MODAL -->
        <div class="modal fade" id="view<?= $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white no-print">
                        <h5 class="modal-title"><?= $row['plant_name'] ?> - <?= $row['crop_type'] ?></h5>
                        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body print-area">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <img src="<?= $row['report_image'] ?>" class="img-fluid yield-img" alt="">
                            </div>
                            <div class="col-md-8">
                                <p><strong>Plant Name:</strong> <?= $row['plant_name'] ?></p>
                                <p><strong>Crop Type:</strong> <?= $row['crop_type'] ?></p>
                                <p><strong>Season:</strong> <?= $row['season'] ?></p>
                                <p><strong>Field Area:</strong> <?= $row['field_area'] ?> ha</p>
                                <p><strong>Yield Quantity:</strong> <?= $row['yield_quantity'] ?> kg</p>
                                <p><strong>Quality Grade:</strong> <?= $row['quality_grade'] ?></p>
                                <p><strong>Harvest Date:</strong> <?= $row['harvested_date'] ?></p>
                                <p><strong>Losses:</strong> <?= $row['losses'] ?> kg</p>
                                <p><strong>Fertilizer Used:</strong> <?= $row['fertilizer_used'] ?></p>
                                <p><strong>Water Used:</strong> <?= $row['water_used'] ?></p>
                                <p><strong>Pest/Disease Incidence:</strong> <?= $row['pest_disease_incidence'] ?></p>
                                <p><strong>Notes:</strong> <?= $row['notes'] ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer no-print">
                        <button class="btn btn-outline-success" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="8" class="text-center text-muted">No data available</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
