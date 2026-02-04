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

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
}
.card-icon{
    font-size:32px;
}
.small-text{
    font-size:14px;
    color:#6c757d;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white py-3 border-bottom">🌱 Admin Panel</h4>
    <a href="Dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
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
<nav class="navbar navbar-light bg-white shadow-sm">
<div class="container-fluid">
    <span class="navbar-brand fw-bold">Dashboard Overview</span>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <i class="bi bi-person-circle fs-4"></i>
    </div>
</div>
</nav>

<!-- STAT CARDS -->
<div class="container-fluid mt-4">
<div class="row g-4">

<div class="col-md-3">
<div class="card shadow-sm">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Total Crops</h6>
<h3>120</h3>
<p class="small-text">Registered plant varieties</p>
</div>
<i class="bi bi-flower1 text-success card-icon"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow-sm">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Fields</h6>
<h3>58</h3>
<p class="small-text">Active cultivation lands</p>
</div>
<i class="bi bi-geo-alt text-primary card-icon"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow-sm">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Farmers</h6>
<h3>340</h3>
<p class="small-text">Registered users</p>
</div>
<i class="bi bi-people text-warning card-icon"></i>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow-sm">
<div class="card-body d-flex justify-content-between">
<div>
<h6>Harvest Ready</h6>
<h3>18</h3>
<p class="small-text">Fields ready for harvest</p>
</div>
<i class="bi bi-check-circle text-danger card-icon"></i>
</div>
</div>
</div>

</div>

<!-- MAIN SECTION -->
<div class="row mt-4">

<!-- CROP DISTRIBUTION CARD -->
<div class="col-md-8">
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-pie-chart me-2"></i>Crop Distribution
</div>
<div class="card-body">
<p class="small-text">
This chart shows the percentage distribution of cultivated crops across all registered fields.
It helps administrators analyze dominant crop types and plan resources efficiently.
</p>
<canvas id="cropChart"></canvas>
</div>
</div>
</div>

<!-- CALENDAR CARD -->
<div class="col-md-4">
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-calendar-event me-2"></i>Today’s Schedule
</div>
<div class="card-body">
<ul class="list-group">
<li class="list-group-item">🌱 Seed Distribution</li>
<li class="list-group-item">🚜 Field Inspection</li>
<li class="list-group-item">🌧 Weather Review</li>
<li class="list-group-item">📋 Report Submission</li>
</ul>
</div>
</div>
</div>

</div>

<!-- INFORMATION + NOTIFICATIONS -->
<div class="row mt-4">

<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-info-circle me-2"></i>System Information
</div>
<div class="card-body">
<p>
The Plant Management Information System helps administrators manage crops,
monitor fields, track farmers, analyze production data, and respond quickly
to environmental alerts. The system updates key activities in real time.
</p>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-header fw-bold">
<i class="bi bi-bell me-2"></i>Live Notifications
</div>
<div class="card-body">
<ul class="list-group" id="notificationList">
<li class="list-group-item">System initialized successfully</li>
</ul>
</div>
</div>
</div>

</div>

</div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('cropChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Paddy', 'Vegetables', 'Fruits', 'Other'],
        datasets: [{
            data: [45, 25, 20, 10]
        }]
    }
});
</script>

<!-- AUTO NOTIFICATION SCRIPT -->
<script>
const notifications = [
    "🌧 Heavy rain expected tomorrow",
    "🌾 Harvest reminder for Paddy fields",
    "🐛 Pest alert in northern region",
    "🚜 Field inspection scheduled",
    "📊 Monthly report ready for review"
];

let index = 0;
setInterval(() => {
    const list = document.getElementById("notificationList");
    const item = document.createElement("li");
    item.className = "list-group-item";
    item.textContent = notifications[index];
    list.prepend(item);

    if(list.children.length > 5){
        list.removeChild(list.lastChild);
    }

    index = (index + 1) % notifications.length;
}, 4000);
</script>

</body>
</html>


