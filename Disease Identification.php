<?php
include "db.php";

/* BLOCK WRITE ACTIONS */
if(isset($_POST['save']) || isset($_GET['edit']) || isset($_GET['delete'])){
    die("Access Denied");
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$safe = mysqli_real_escape_string($conn,$search);

$sql = "SELECT * FROM pest_disease_identification
        WHERE plant_name LIKE '%$safe%' OR pest_disease_name LIKE '%$safe%'
        ORDER BY plant_name ASC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pest & Disease Identification</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f4f7fb}
.section-title{color:#2e7d32;font-weight:700}
.card{border-radius:16px}
.table-hover tbody tr:hover{background:#e8f5e9}

/* PRINT */
@media print{
    body *{visibility:hidden}
    .print-area, .print-area *{visibility:visible}
    .print-area{position:absolute;top:0;left:0;width:100%}
    .no-print{display:none!important}
}
img.pest-img{width:60px;height:60px;object-fit:cover;border-radius:8px;}
</style>
</head>
<body>

<div class="container py-5 no-print">

    <!-- TITLE -->
    <div class="text-center mb-4">
        <h2 class="section-title">
            <i class="bi bi-bug"></i> Pest & Disease Identification
        </h2>
        <p class="text-muted">Identify pests and diseases with control recommendations</p>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-9">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by Plant or Pest/Disease"
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3 text-end">
            <button class="btn btn-success"><i class="bi bi-search"></i> Search</button>
            <a href="pest_disease_view.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Reset</a>
        </div>
    </form>

    <!-- TABLE -->
    <div class="card p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Plant</th>
                        <th>Pest/Disease</th>
                        <th>Type</th>
                        <th>Severity</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($result)>0): ?>
                    <?php while($row=mysqli_fetch_assoc($result)): ?>
                        <tr class="text-center">
                            <td><?= htmlspecialchars($row['plant_name']) ?></td>
                            <td><?= htmlspecialchars($row['pest_disease_name']) ?></td>
                            <td><?= htmlspecialchars($row['type']) ?></td>
                            <td><?= htmlspecialchars($row['severity']) ?></td>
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
                                        <h5 class="modal-title"><?= $row['plant_name'] ?> – <?= $row['pest_disease_name'] ?></h5>
                                        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body print-area">
                                        <h4 class="text-center mb-3">🌱 Plant Management Information System</h4>
                                        <hr>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <img src="<?= $row['image_url'] ?>" class="img-fluid pest-img" alt="">
                                            </div>
                                            <div class="col-md-8">
                                                <p><strong>Plant Name:</strong> <?= $row['plant_name'] ?></p>
                                                <p><strong>Pest/Disease:</strong> <?= $row['pest_disease_name'] ?></p>
                                                <p><strong>Type:</strong> <?= $row['type'] ?></p>
                                                <p><strong>Affected Stage:</strong> <?= $row['affected_stage'] ?></p>
                                                <p><strong>Severity:</strong> <?= $row['severity'] ?></p>
                                                <p><strong>Control Method:</strong> <?= $row['control_method'] ?></p>
                                                <p><strong>Chemical Recommendation:</strong> <?= $row['chemical_recommendation'] ?></p>
                                                <p><strong>Biological Recommendation:</strong> <?= $row['biological_recommendation'] ?></p>
                                                <p><strong>Cultural Practices:</strong> <?= $row['cultural_practices'] ?></p>
                                                <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($row['description'])) ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer no-print">
                                        <button class="btn btn-outline-success" onclick="window.print()">
                                            <i class="bi bi-printer"></i> Print
                                        </button>
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No data available</td>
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
