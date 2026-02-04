<?php
include "db.php";

/* BLOCK WRITE ACTIONS */
if(isset($_POST['save']) || isset($_GET['edit']) || isset($_GET['delete'])){
    die("Access Denied");
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$safe = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM fertilizer_water_management
        WHERE plant_name LIKE '%$safe%'
        ORDER BY plant_name ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fertilizer & Water Management</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f4f7fb}
.section-title{color:#2e7d32;font-weight:700}
.card{border-radius:16px}
.table-hover tbody tr:hover{background:#e8f5e9}

/* PRINT */
@media print{
    body *{visibility:hidden}
    .print-area,.print-area *{visibility:visible}
    .print-area{position:absolute;top:0;left:0;width:100%}
    .no-print{display:none!important}
}
</style>
</head>

<body>

<div class="container py-5 no-print">

    <!-- TITLE -->
    <div class="text-center mb-4">
        <h2 class="section-title">
            <i class="bi bi-droplet-half"></i>
            Fertilizer & Water Management
        </h2>
        <p class="text-muted">
            Optimize fertilizer usage and irrigation scheduling
        </p>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-9">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by Plant Name"
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3 text-end">
            <button class="btn btn-success">
                <i class="bi bi-search"></i> Search
            </button>
            <a href="fertilizer_water_view.php" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Reset
            </a>
        </div>
    </form>

    <!-- TABLE -->
    <div class="card p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Plant</th>
                        <th>Fertilizer</th>
                        <th>Quantity</th>
                        <th>Irrigation</th>
                        <th>Frequency</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($result)>0): ?>
                <?php while($row=mysqli_fetch_assoc($result)): ?>
                <tr class="text-center">
                    <td><?= htmlspecialchars($row['plant_name']) ?></td>
                    <td><?= htmlspecialchars($row['fertilizer_type']) ?></td>
                    <td><?= htmlspecialchars($row['fertilizer_quantity']) ?></td>
                    <td><?= htmlspecialchars($row['irrigation_method']) ?></td>
                    <td><?= htmlspecialchars($row['irrigation_frequency']) ?></td>
                    <td>
                        <button class="btn btn-outline-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#view<?= $row['id'] ?>">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>

                <!-- VIEW MODAL -->
                <div class="modal fade" id="view<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header bg-success text-white no-print">
                                <h5 class="modal-title">
                                    <?= $row['plant_name'] ?> – Fertilizer & Water Plan
                                </h5>
                                <button class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <!-- PRINT AREA -->
                            <div class="modal-body print-area">
                                <h4 class="text-center mb-3">
                                    🌱 Plant Management Information System
                                </h4>
                                <hr>

                                <div class="row g-3">
                                    <div class="col-md-6"><strong>Plant Name:</strong> <?= $row['plant_name'] ?></div>
                                    <div class="col-md-6"><strong>Growth Stage:</strong> <?= $row['growth_stage'] ?></div>

                                    <div class="col-md-6"><strong>Fertilizer Type:</strong> <?= $row['fertilizer_type'] ?></div>
                                    <div class="col-md-6"><strong>Fertilizer Quantity:</strong> <?= $row['fertilizer_quantity'] ?></div>

                                    <div class="col-md-6"><strong>Application Method:</strong> <?= $row['application_method'] ?></div>
                                    <div class="col-md-6"><strong>Application Frequency:</strong> <?= $row['application_frequency'] ?></div>

                                    <div class="col-md-6"><strong>Water Requirement:</strong> <?= $row['water_requirement'] ?></div>
                                    <div class="col-md-6"><strong>Irrigation Method:</strong> <?= $row['irrigation_method'] ?></div>

                                    <div class="col-md-6"><strong>Irrigation Frequency:</strong> <?= $row['irrigation_frequency'] ?></div>
                                    <div class="col-md-6"><strong>Soil Moisture:</strong> <?= $row['soil_moisture'] ?></div>

                                    <div class="col-12">
                                        <strong>Description:</strong>
                                        <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                                    </div>
                                </div>
                            </div>

                            <!-- FOOTER -->
                            <div class="modal-footer no-print">
                                <button class="btn btn-outline-success"
                                        onclick="window.print()">
                                    <i class="bi bi-printer"></i> Print
                                </button>
                                <button class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                    Close
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No data available
                    </td>
                </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
