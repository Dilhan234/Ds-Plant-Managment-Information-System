<?php
include "db.php";

/* BLOCK ALL WRITE ACTIONS */
if (
    isset($_POST['save']) ||
    isset($_GET['edit']) ||
    isset($_GET['delete'])
) {
    die("Access Denied");
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$safeSearch = mysqli_real_escape_string($conn, $search);

$sql = "SELECT * FROM soil_climate_requirements
        WHERE plant_name LIKE '%$safeSearch%'
        ORDER BY plant_name ASC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Soil & Climate Requirements</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f7fb;
}
.section-title{
    color:#2e7d32;
    font-weight:700;
}
.card{
    border-radius:16px;
}
.table-hover tbody tr:hover{
    background:#e8f5e9;
}

/* PRINT STYLE */
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
}
</style>
</head>

<body>

<div class="container py-5 no-print">

    <!-- TITLE -->
    <div class="text-center mb-4">
        <h2 class="section-title">
            <i class="bi bi-cloud-sun-fill"></i>
            Soil & Climate Requirements
        </h2>
        <p class="text-muted">
            Identify suitable soil types and climate conditions for crops
        </p>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-9">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search by Plant Name"
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3 text-end">
            <button class="btn btn-success">
                <i class="bi bi-search"></i> Search
            </button>
            <a href="soil_climate_view_print.php" class="btn btn-secondary">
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
                        <th>Soil Type</th>
                        <th>pH</th>
                        <th>Climate</th>
                        <th>Temperature</th>
                        <th>Rainfall</th>
                        <th>View</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="text-center">
                        <td><?= htmlspecialchars($row['plant_name']) ?></td>
                        <td><?= htmlspecialchars($row['soil_type']) ?></td>
                        <td><?= htmlspecialchars($row['soil_ph']) ?></td>
                        <td><?= htmlspecialchars($row['climate_type']) ?></td>
                        <td><?= $row['temperature_min'] ?> – <?= $row['temperature_max'] ?></td>
                        <td><?= htmlspecialchars($row['rainfall']) ?></td>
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
                                        <?= $row['plant_name'] ?> – Soil & Climate Details
                                    </h5>
                                    <button type="button"
                                            class="btn-close btn-close-white"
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
                                        <div class="col-md-6"><strong>Soil Type:</strong> <?= $row['soil_type'] ?></div>

                                        <div class="col-md-6"><strong>Soil Texture:</strong> <?= $row['soil_texture'] ?></div>
                                        <div class="col-md-6"><strong>Soil pH:</strong> <?= $row['soil_ph'] ?></div>

                                        <div class="col-md-6"><strong>Drainage:</strong> <?= $row['drainage'] ?></div>
                                        <div class="col-md-6"><strong>Climate Type:</strong> <?= $row['climate_type'] ?></div>

                                        <div class="col-md-6"><strong>Temperature:</strong>
                                            <?= $row['temperature_min'] ?> – <?= $row['temperature_max'] ?>
                                        </div>
                                        <div class="col-md-6"><strong>Rainfall:</strong> <?= $row['rainfall'] ?></div>

                                        <div class="col-md-6"><strong>Humidity:</strong> <?= $row['humidity'] ?></div>
                                        <div class="col-md-6"><strong>Sunlight:</strong> <?= $row['sunlight'] ?></div>

                                        <div class="col-md-6"><strong>Altitude:</strong> <?= $row['altitude'] ?></div>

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
                        <td colspan="7" class="text-center text-muted">
                            No data found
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

