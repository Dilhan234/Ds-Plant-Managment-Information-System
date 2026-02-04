<?php
include "db.php"; // connect to database

// Get search/filter values
$search_name = $_GET['plant_name'] ?? '';
$search_code = $_GET['plant_code'] ?? '';
$search_type = $_GET['crop_type'] ?? '';
$search_season = $_GET['season'] ?? '';

// Build SQL query with filters
$query = "SELECT * FROM plants_details WHERE 1";

if($search_name != '') {
    $query .= " AND plant_name LIKE '%$search_name%'";
}
if($search_code != '') {
    $query .= " AND plant_code LIKE '%$search_code%'";
}
if($search_type != '') {
    $query .= " AND crop_type LIKE '%$search_type%'";
}
if($search_season != '') {
    $query .= " AND season LIKE '%$search_season%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Plant Database View</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f7fb; }
        .section-title { color: #2e7d32; font-weight: 700; }
        .card { border-radius: 15px; }
        .table th, .table td { vertical-align: middle; }
        .table-hover tbody tr:hover { background-color: #e8f5e9; }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="section-title"><i class="bi bi-flower1"></i> Plant Database Management</h2>
        <p class="text-muted">Search and filter plant records</p>
    </div>

    <!-- Search & Filter Form -->
    <div class="card p-4 mb-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="plant_name" value="<?= htmlspecialchars($search_name) ?>" class="form-control" placeholder="Plant Name">
            </div>
            <div class="col-md-3">
                <input type="text" name="plant_code" value="<?= htmlspecialchars($search_code) ?>" class="form-control" placeholder="Plant Code">
            </div>
            <div class="col-md-3">
                <input type="text" name="crop_type" value="<?= htmlspecialchars($search_type) ?>" class="form-control" placeholder="Crop Type">
            </div>
            <div class="col-md-3">
                <input type="text" name="season" value="<?= htmlspecialchars($search_season) ?>" class="form-control" placeholder="Season">
            </div>
            <div class="col-12 text-end">
                <button class="btn btn-success"><i class="bi bi-search"></i> Search</button>
                <a href="view_plants.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i> Reset</a>
            </div>
        </form>
    </div>

    <!-- Plant Table -->
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Plant Name</th>
                        <th>Plant Code</th>
                        <th>Crop Type</th>
                        <th>Season</th>
                        <th>Growth Stage</th>
                        <th>Soil Type</th>
                        <th>Climate</th>
                        <th>Fertilizer</th>
                        <th>Water</th>
                        <th>Pest/Disease</th>
                        <th>Yield</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($result) > 0){
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['plant_name']}</td>
                                <td>{$row['plant_code']}</td>
                                <td>{$row['crop_type']}</td>
                                <td>{$row['season']}</td>
                                <td>{$row['growth_stage']}</td>
                                <td>{$row['soil_type']}</td>
                                <td>{$row['climate']}</td>
                                <td>{$row['fertilizer']}</td>
                                <td>{$row['water']}</td>
                                <td>{$row['pest_disease']}</td>
                                <td>{$row['yield_info']}</td>
                                <td>{$row['description']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='13' class='text-center'>No records found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
