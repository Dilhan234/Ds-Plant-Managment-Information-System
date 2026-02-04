<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plant Management Info with Collapse</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* Navbar Transparent */
    .navbar {
      background-color: rgba(0, 0, 0, 0.3) !important;
    }
    .navbar-nav .nav-link {
      color: green !important;
      font-weight: 500;
      display: flex;
      align-items: center;
    }
    .navbar-nav .nav-link i {
      margin-right: 5px;
    }
    .navbar-nav .nav-link:hover {
      color: darkgreen !important;
    }
    .navbar-brand {
      color: green !important;
    }
    .navbar-brand:hover {
      color: darkgreen !important;
    }

    /* Banner Image */
    .banner {
      width: 100%;
      height: 400px;
      background: url('./img/Emerging-web-design-trends-for-2021.webp') no-repeat center center;
      background-size: cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: white;
      text-shadow: 1px 1px 5px black;
      font-size: 2rem;
      font-weight: bold;
      text-align: center;
    }

    /* More Info Button */
    .btn-more-info {
      margin-top: 20px;
      background-color: red;
      border: none;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s;
    }
    .btn-more-info:hover {
      background-color: darkred;
    }

    /* Cards Section */
    .card-title {
      font-weight: bold;
      display: flex;
      align-items: center;
    }
    .card-title i {
      margin-right: 8px;
      color: green;
      font-size: 1.5rem;
    }
    .card:hover {
      transform: translateY(-5px);
      transition: transform 0.3s, box-shadow 0.3s;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .collapse-content {
      margin-top: 10px;
    }
    #count {
        background: linear-gradient(135deg, #28a745, #1e7e34); /* Green gradient */
        color: white;
        padding: 80px 0;
    }

    .count-section {
        text-align: center;
    }

    .count-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 40px 20px;
        margin: 20px 0;
        transition: transform 0.3s, background 0.3s;
    }

    .count-box:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.2);
    }

    .count-icon {
        font-size: 50px;
        margin-bottom: 15px;
        color: #fff;
    }

    .count-number {
        font-size: 40px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .count-title {
        font-size: 18px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .count-icon {
            font-size: 40px;
        }
        .count-number {
            font-size: 32px;
        }
    }
        .section-title{
            color:#2e7d32;
            font-weight:700;
        }
        .search-card{
            border-radius:18px;
            transition:0.3s;
        }
        .search-card:hover{
            transform: translateY(-6px);
            box-shadow:0 12px 25px rgba(0,0,0,0.15);
        }
        .icon-box{
            font-size:30px;
            color:#2e7d32;
        }
        .search-btn{
            background:#2e7d32;
            border:none;
        }
        .search-btn:hover{
            background:#1b5e20;
        }
        .plant-card{
            border-radius:16px;
            overflow:hidden;
            transition:0.3s;
        }
        .plant-card:hover{
            transform: scale(1.04);
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }
        .badge-custom{
            background:#e8f5e9;
            color:#2e7d32;
        }

        .section-title{
            color:#2e7d32;
            font-weight:700;
        }
        .feature-card{
            border-radius:18px;
            padding:30px 20px;
            text-align:center;
            transition:0.3s ease-in-out;
            height:100%;
            cursor:pointer;
        }
        .feature-card:hover{
            transform: translateY(-10px);
            box-shadow:0 12px 25px rgba(0,0,0,0.2);
        }
        .feature-icon{
            font-size:42px;
            color:#2e7d32;
            margin-bottom:15px;
        }
        .feature-card.active{
            background:#e8f5e9;
            border:2px solid #2e7d32;
        }
  </style>
</head>
<body>

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
      <i class="bi bi-house-door-fill"></i> MyWebsite
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about"><i class="bi bi-info-circle"></i> About</a></li>
        <li class="nav-item"><a class="nav-link" href="#info"><i class="bi bi-book"></i> Info</a></li>
        <li class="nav-item"><a class="nav-link" href="#blog"><i class="bi bi-pencil-square"></i> Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact"><i class="bi bi-envelope"></i> Contact</a></li>
      </ul>
      <!-- Admin Login Button -->
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#adminLoginModal">
        <i class="bi bi-person-circle"></i> Admin Login
      </button>
    </div>
  </div>
</nav>

<!-- Admin Login Modal -->
<div class="modal fade" id="adminLoginModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="adminLoginForm">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title"><i class="bi bi-person-circle"></i> Admin Login</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="adminUsername" class="form-label">Username</label>
            <input type="text" class="form-control" id="adminUsername" placeholder="Enter username" required>
          </div>
          <div class="mb-3">
            <label for="adminPassword" class="form-label">Password</label>
            <input type="password" class="form-control" id="adminPassword" placeholder="Enter password" required>
          </div>
          <div id="loginAlert" class="alert alert-danger d-none" role="alert">
            Invalid username or password!
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success w-100">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Login JS -->
<script>
document.getElementById('adminLoginForm').addEventListener('submit', function(e){
  e.preventDefault();

  const username = document.getElementById('adminUsername').value;
  const password = document.getElementById('adminPassword').value;
  const alertBox = document.getElementById('loginAlert');

  // Example validation
  if(username === "admin" && password === "12345") {
    // Hide alert if any
    alertBox.classList.add('d-none');
    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('adminLoginModal')).hide();
    // Redirect to dashboard.php
    window.location.href = "dashboard.php";
  } else {
    alertBox.classList.remove('d-none');
  }
});
</script>
<!-- Navbar End -->


  <!-- Banner Section -->
  <div class="banner">
    Welcome to My Website
    <a href="#plant-info" class="btn btn-more-info">More Info</a>
  </div>
  <section id="about" class="about">
    <!-- About Section -->
<div class="container mt-5" id="about">
    <h2 class="mb-4 text-center">About Us</h2>
    <div class="row align-items-center">
      <!-- Image -->
      <div class="col-md-6 mb-3 mb-md-0">
        <img src="./img/PEAK-BEINGS-YTT-Article-Image-Blank.jpg" class="img-fluid rounded shadow" alt="About Image">
      </div>
      <!-- Paragraph Text -->
      <div class="col-md-6">
        <p>
          Welcome to MyWebsite! We provide detailed guidance on plant management, fertilization, irrigation, and pest control to help your garden or farm thrive. Our goal is to make plant care easy, efficient, and enjoyable for everyone—from hobbyists to professional farmers.
        </p>
        <p>
          Our team of experts constantly updates the content with best practices, tips, and eco-friendly solutions to keep your plants healthy. Explore our sections for more information and practical advice!
        </p>
      </div>
    </div>
  </div>
  
  </section>
  <section id="plant" class="plant-section">
    <div class="container py-5">

    <!-- Title -->
    <div class="text-center mb-4">
        <h2 class="section-title">
            <i class="bi bi-search"></i> Search & Filter Plants
        </h2>
        <p class="text-muted">Search plants by name, code, crop type, or season</p>
    </div>

    <!-- Search Section -->
    <div class="card search-card p-4 mb-5">
        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Plant Name</label>
                <input type="text" id="plantName" class="form-control" placeholder="e.g. Rice">
            </div>

            <div class="col-md-3">
                <label class="form-label">Plant Code</label>
                <input type="text" id="plantCode" class="form-control" placeholder="e.g. PL-101">
            </div>

            <div class="col-md-3">
                <label class="form-label">Crop Type</label>
                <select id="cropType" class="form-select">
                    <option value="">All</option>
                    <option value="Cereal">Cereal</option>
                    <option value="Vegetable">Vegetable</option>
                    <option value="Fruit">Fruit</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Season</label>
                <select id="season" class="form-select">
                    <option value="">All</option>
                    <option value="Yala">Yala</option>
                    <option value="Maha">Maha</option>
                </select>
            </div>

            <div class="col-12 text-center mt-4">
                <button class="btn btn-success search-btn px-5" onclick="searchPlants()">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </div>

    <!-- Result Cards -->
    <div class="row g-4" id="plantCards">

        <!-- 1 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Rice" data-code="PL-101" data-type="Cereal" data-season="Yala">
            <div class="card plant-card p-3">
                <h5>Rice</h5>
                <span class="badge badge-custom">PL-101</span>
                <p class="mt-2">Crop Type: Cereal<br>Season: Yala</p>
            </div>
        </div>

        <!-- 2 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Maize" data-code="PL-102" data-type="Cereal" data-season="Maha">
            <div class="card plant-card p-3">
                <h5>Maize</h5>
                <span class="badge badge-custom">PL-102</span>
                <p class="mt-2">Crop Type: Cereal<br>Season: Maha</p>
            </div>
        </div>

        <!-- 3 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Tomato" data-code="PL-201" data-type="Vegetable" data-season="Yala">
            <div class="card plant-card p-3">
                <h5>Tomato</h5>
                <span class="badge badge-custom">PL-201</span>
                <p class="mt-2">Crop Type: Vegetable<br>Season: Yala</p>
            </div>
        </div>

        <!-- 4 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Chili" data-code="PL-202" data-type="Vegetable" data-season="Maha">
            <div class="card plant-card p-3">
                <h5>Chili</h5>
                <span class="badge badge-custom">PL-202</span>
                <p class="mt-2">Crop Type: Vegetable<br>Season: Maha</p>
            </div>
        </div>

        <!-- 5 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Banana" data-code="PL-301" data-type="Fruit" data-season="Yala">
            <div class="card plant-card p-3">
                <h5>Banana</h5>
                <span class="badge badge-custom">PL-301</span>
                <p class="mt-2">Crop Type: Fruit<br>Season: Yala</p>
            </div>
        </div>

        <!-- 6 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Papaya" data-code="PL-302" data-type="Fruit" data-season="Maha">
            <div class="card plant-card p-3">
                <h5>Papaya</h5>
                <span class="badge badge-custom">PL-302</span>
                <p class="mt-2">Crop Type: Fruit<br>Season: Maha</p>
            </div>
        </div>

        <!-- 7 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Potato" data-code="PL-203" data-type="Vegetable" data-season="Yala">
            <div class="card plant-card p-3">
                <h5>Potato</h5>
                <span class="badge badge-custom">PL-203</span>
                <p class="mt-2">Crop Type: Vegetable<br>Season: Yala</p>
            </div>
        </div>

        <!-- 8 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Green Gram" data-code="PL-103" data-type="Cereal" data-season="Maha">
            <div class="card plant-card p-3">
                <h5>Green Gram</h5>
                <span class="badge badge-custom">PL-103</span>
                <p class="mt-2">Crop Type: Cereal<br>Season: Maha</p>
            </div>
        </div>

        <!-- 9 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Onion" data-code="PL-204" data-type="Vegetable" data-season="Yala">
            <div class="card plant-card p-3">
                <h5>Onion</h5>
                <span class="badge badge-custom">PL-204</span>
                <p class="mt-2">Crop Type: Vegetable<br>Season: Yala</p>
            </div>
        </div>

        <!-- 10 -->
        <div class="col-lg-4 col-md-6 plant-item" data-name="Mango" data-code="PL-303" data-type="Fruit" data-season="Maha">
            <div class="card plant-card p-3">
                <h5>Mango</h5>
                <span class="badge badge-custom">PL-303</span>
                <p class="mt-2">Crop Type: Fruit<br>Season: Maha</p>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Search Script -->
<script>
function searchPlants(){
    const name = document.getElementById("plantName").value.toLowerCase();
    const code = document.getElementById("plantCode").value.toLowerCase();
    const type = document.getElementById("cropType").value;
    const season = document.getElementById("season").value;

    document.querySelectorAll(".plant-item").forEach(card=>{
        const cName = card.dataset.name.toLowerCase();
        const cCode = card.dataset.code.toLowerCase();
        const cType = card.dataset.type;
        const cSeason = card.dataset.season;

        let show = true;

        if(name && !cName.includes(name)) show = false;
        if(code && !cCode.includes(code)) show = false;
        if(type && cType !== type) show = false;
        if(season && cSeason !== season) show = false;

        card.style.display = show ? "block" : "none";
    });
}
</script>
  </section>
 <section id="info" class="info-calender">
    <div class="container py-5">

        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="section-title">
                <i class="bi bi-stars"></i> Key Features
            </h2>
            <p class="text-muted">
                Powerful tools available in the Plant Management Information System
            </p>
        </div>

        <!-- Feature Cards -->
        <div class="row g-4">

            <!-- 1 -->
            <div class="col-lg-4 col-md-6">
                <a href="plant_info.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-database feature-icon"></i>
                        <h5>Plant Database Management</h5>
                        <p class="text-muted">
                            Store, update, and manage complete plant and crop records efficiently.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 2 -->
            <div class="col-lg-4 col-md-6">
                <a href="Crop.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-graph-up-arrow feature-icon"></i>
                        <h5>Crop & Plant Growth Stages</h5>
                        <p class="text-muted">
                            Track each growth stage from planting to harvesting.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 3 -->
            <div class="col-lg-4 col-md-6">
                <a href="Soil.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-cloud-sun feature-icon"></i>
                        <h5>Soil & Climate Requirements</h5>
                        <p class="text-muted">
                            Identify suitable soil types and climate conditions for crops.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 4 -->
            <div class="col-lg-4 col-md-6">
                <a href="Water Management.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-droplet-half feature-icon"></i>
                        <h5>Fertilizer & Water Management</h5>
                        <p class="text-muted">
                            Optimize fertilizer usage and irrigation scheduling.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 5 -->
            <div class="col-lg-4 col-md-6">
                <a href="Disease Identification.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-bug feature-icon"></i>
                        <h5>Pest & Disease Identification</h5>
                        <p class="text-muted">
                            Identify pests and diseases with control recommendations.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 6 -->
            <div class="col-lg-4 col-md-6">
                <a href="Crop Calendar.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-calendar-check feature-icon"></i>
                        <h5>Crop Calendar & Recommendations</h5>
                        <p class="text-muted">
                            Seasonal planting schedules and expert crop recommendations.
                        </p>
                    </div>
                </a>
            </div>

            <!-- 7 -->
            <div class="col-lg-4 col-md-6">
                <a href="Yield Tracking.php" class="feature-link">
                    <div class="card feature-card">
                        <i class="bi bi-bar-chart-line feature-icon"></i>
                        <h5>Yield Tracking & Reports</h5>
                        <p class="text-muted">
                            Monitor crop yields and generate performance reports.
                        </p>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>

<section id="blog" class="blog">
<!-- Blog Section -->
<div class="container mt-5" id="blog">
    <h2 class="mb-4 text-center">Our Blog</h2>
    <div class="row g-4">
      <!-- Blog Card 1 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="img/image1-1024x682.webp" class="card-img-top" alt="Blog 1">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-journal-text"></i> How to Start Gardening</h5>
            <p class="card-text">A beginner’s guide to planting and growing your first garden successfully.</p>
            <a href="https://example.com/blog1" target="_blank" class="btn btn-success w-100">
              <i class="bi bi-arrow-right-circle"></i> Read More
            </a>
          </div>
        </div>
      </div>
  
      <!-- Blog Card 2 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="img/380433403.avif" class="card-img-top" alt="Blog 2">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-journal-text"></i> Organic Fertilizers</h5>
            <p class="card-text">Learn about eco-friendly fertilization methods for healthier plants and soil.</p>
            <a href="https://example.com/blog2" target="_blank" class="btn btn-success w-100">
              <i class="bi bi-arrow-right-circle"></i> Read More
            </a>
          </div>
        </div>
      </div>
  
      <!-- Blog Card 3 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="img/2.-Pest-Control-Tips-for-Gardeners.-Protecting-Your-Plants-from-Unwanted-Visitors.png" class="card-img-top" alt="Blog 3">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-journal-text"></i> Pest Control Tips</h5>
            <p class="card-text">Effective and safe ways to manage pests in your garden without chemicals.</p>
            <a href="https://example.com/blog3" target="_blank" class="btn btn-success w-100">
              <i class="bi bi-arrow-right-circle"></i> Read More
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section id="news" class="news">
    <!-- News Update Section with Clickable Items -->
<div class="container mt-5" id="news">
    <h2 class="mb-4 text-center">Latest News</h2>
    <div class="row">
      <div class="col-12">
        <div class="card shadow-sm p-3 bg-light" style="overflow: hidden; position: relative; height: 120px;">
          <div id="news-feed" style="position: absolute; width: 100%; transition: transform 0.5s ease-in-out;">
            
            <!-- Each news item is clickable -->
            <p class="mb-1 news-item" data-url="https://example.com/news1"><i class="bi bi-megaphone-fill"></i> Fertilization schedules updated for January 2026.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news2"><i class="bi bi-megaphone-fill"></i> New plant disease prevention tips released.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news3"><i class="bi bi-megaphone-fill"></i> Organic pest control workshop scheduled this weekend.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news4"><i class="bi bi-megaphone-fill"></i> Irrigation techniques for drought-resistant crops now available.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news5"><i class="bi bi-megaphone-fill"></i> Seasonal pruning tips for fruit trees added.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news6"><i class="bi bi-megaphone-fill"></i> Greenhouse temperature monitoring guide updated.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news7"><i class="bi bi-megaphone-fill"></i> Soil testing kits now recommended for better yields.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news8"><i class="bi bi-megaphone-fill"></i> Community garden initiative launched in your area.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news9"><i class="bi bi-megaphone-fill"></i> New irrigation technologies featured in blog.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news10"><i class="bi bi-megaphone-fill"></i> Crop rotation strategies for healthier soil posted.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news11"><i class="bi bi-megaphone-fill"></i> Fertilizer application reminders for February sent.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news12"><i class="bi bi-megaphone-fill"></i> Organic composting workshop scheduled next week.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news13"><i class="bi bi-megaphone-fill"></i> New guidelines for greenhouse lighting published.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news14"><i class="bi bi-megaphone-fill"></i> Disease-resistant plant varieties now available.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news15"><i class="bi bi-megaphone-fill"></i> Eco-friendly pesticide alternatives updated.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news16"><i class="bi bi-megaphone-fill"></i> Seasonal planting calendar for vegetables added.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news17"><i class="bi bi-megaphone-fill"></i> Tips for improving soil moisture retention shared.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news18"><i class="bi bi-megaphone-fill"></i> Advanced pruning techniques for ornamental plants posted.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news19"><i class="bi bi-megaphone-fill"></i> New irrigation schedules for rice fields available.</p>
            <p class="mb-1 news-item" data-url="https://example.com/news20"><i class="bi bi-megaphone-fill"></i> Winter crop management strategies now live.</p>
  
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- JavaScript for auto-scroll + clickable news -->
  <script>
    const feed = document.getElementById('news-feed');
    const newsItems = feed.children;
    let index = 0;
  
    function showNextNews() {
      index++;
      if (index >= newsItems.length) index = 0;
      const offset = -index * 24; // adjust based on line height
      feed.style.transform = `translateY(${offset}px)`;
    }
  
    setInterval(showNextNews, 3000); // rotate every 3 seconds
  
    // Make news items clickable
    document.querySelectorAll('.news-item').forEach(item => {
      item.style.cursor = 'pointer';
      item.addEventListener('click', () => {
        const url = item.getAttribute('data-url');
        window.open(url, '_blank'); // opens in new tab
      });
    });
  </script>
</section>
<section id="Gallery" class="Gallery Section">
  <div class="container py-5">
    
    <!-- Section Title -->
    <div class="text-center mb-5">
        <h2 class="gallery-title">
            <i class="bi bi-images"></i> Image / Gallery Section
        </h2>
        <p class="text-muted">
            Plant Management Information System – Visual Agricultural Resources
        </p>
    </div>

    <!-- Gallery Cards -->
    <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-flower1 card-icon"></i> Healthy Plant Growth</h5>
                    <p class="text-muted">Well-maintained crop showing healthy growth stage.</p>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-seedling card-icon"></i> Seedling Stage</h5>
                    <p class="text-muted">Early growth stage of crop development.</p>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-bug card-icon"></i> Pest Damage</h5>
                    <p class="text-muted">Crop damage caused by insect infestation.</p>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-droplet card-icon"></i> Irrigation Field</h5>
                    <p class="text-muted">Efficient water management in agricultural land.</p>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-virus card-icon"></i> Plant Disease</h5>
                    <p class="text-muted">Leaf disease symptoms identification.</p>
                </div>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-tools card-icon"></i> Field Demonstration</h5>
                    <p class="text-muted">Practical farming demonstration in the field.</p>
                </div>
            </div>
        </div>

        <!-- Card 7 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-tree card-icon"></i> Crop Plantation</h5>
                    <p class="text-muted">Organized crop plantation system.</p>
                </div>
            </div>
        </div>

        <!-- Card 8 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-sun card-icon"></i> Harvest Stage</h5>
                    <p class="text-muted">Crop ready for harvesting stage.</p>
                </div>
            </div>
        </div>

        <!-- Card 9 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-cloud-rain card-icon"></i> Rain-fed Farming</h5>
                    <p class="text-muted">Natural rain-fed agricultural system.</p>
                </div>
            </div>
        </div>

        <!-- Card 10 -->
        <div class="col-lg-4 col-md-6">
            <div class="card gallery-card">
                <img src="" class="card-img-top">
                <div class="card-body">
                    <h5><i class="bi bi-people card-icon"></i> Farmer Training</h5>
                    <p class="text-muted">Agricultural training and awareness programs.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</section>
<!-- Count Section -->
<section id="count">
    <div class="container py-5">

        <div class="row count-section">

            <!-- Farmers -->
            <div class="col-lg-3 col-md-6 count-box">
                <i class="bi bi-tree-fill count-icon"></i>
                <div class="count-number" data-count="1250">0</div>
                <div class="count-title">Farmers</div>
            </div>

            <!-- Agricultural Officers -->
            <div class="col-lg-3 col-md-6 count-box">
                <i class="bi bi-clipboard-check-fill count-icon"></i>
                <div class="count-number" data-count="320">0</div>
                <div class="count-title">Agricultural Officers</div>
            </div>

            <!-- Researchers -->
            <div class="col-lg-3 col-md-6 count-box">
                <i class="bi bi-graph-up-arrow count-icon"></i>
                <div class="count-number" data-count="180">0</div>
                <div class="count-title">Researchers</div>
            </div>

            <!-- Students -->
            <div class="col-lg-3 col-md-6 count-box">
                <i class="bi bi-mortarboard-fill count-icon"></i>
                <div class="count-number" data-count="950">0</div>
                <div class="count-title">Students</div>
            </div>

        </div>
    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Counter JavaScript -->
<script>
    const counters = document.querySelectorAll('.count-number');

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const speed = 50;

            const increment = target / speed;

            if(count < target){
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 30);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
</script>
<section id="job-apply" class="job-apply">
  <div class="container mt-5" id="jobs">
    <h2 class="mb-4 text-center">Job Openings</h2>

    <!-- Search & Filter -->
    <div class="row mb-4">
      <div class="col-md-6 mb-2">
        <input type="text" id="job-search" class="form-control" placeholder="Search for a job...">
      </div>
      <div class="col-md-6 mb-2">
        <select id="job-filter" class="form-select">
          <option value="all">All Categories</option>
          <option value="management">Management</option>
          <option value="science">Science</option>
          <option value="field">Field</option>
          <option value="horticulture">Horticulture</option>
        </select>
      </div>
    </div>

    <div class="row g-4" id="job-cards">

      <!-- Job 1 -->
      <div class="col-md-4 job-item" data-category="management">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Agricultural Manager</h5>
            <p class="card-text">Oversee farm operations, supervise staff, and manage crop production.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 2 -->
      <div class="col-md-4 job-item" data-category="science">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Plant Scientist</h5>
            <p class="card-text">Research and develop new plant varieties and improve crop yield.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 3 -->
      <div class="col-md-4 job-item" data-category="field">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Irrigation Specialist</h5>
            <p class="card-text">Plan and manage irrigation systems to optimize water usage.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 4 -->
      <div class="col-md-4 job-item" data-category="field">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Pest Control Expert</h5>
            <p class="card-text">Identify, prevent, and control pests for healthy crops.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 5 -->
      <div class="col-md-4 job-item" data-category="science">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Soil Scientist</h5>
            <p class="card-text">Analyze soil quality and recommend fertilizers and treatments.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 6 -->
      <div class="col-md-4 job-item" data-category="horticulture">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Horticulturist</h5>
            <p class="card-text">Cultivate plants, flowers, and trees for ornamental and commercial purposes.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 7 -->
      <div class="col-md-4 job-item" data-category="management">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Agronomist</h5>
            <p class="card-text">Advise on crop production, soil management, and sustainability practices.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 8 -->
      <div class="col-md-4 job-item" data-category="management">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Farm Supervisor</h5>
            <p class="card-text">Supervise daily farm operations, workers, and crop schedules.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 9 -->
      <div class="col-md-4 job-item" data-category="science">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Crop Analyst</h5>
            <p class="card-text">Monitor crop growth, yield, and suggest improvements to farmers.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

      <!-- Job 10 -->
      <div class="col-md-4 job-item" data-category="horticulture">
        <div class="card h-100 shadow-sm job-card">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Greenhouse Manager</h5>
            <p class="card-text">Manage greenhouse operations, monitor plants, and control climate conditions.</p>
            <a href="Application/english-application-ol.pdf" target="_blank" class="btn btn-success w-100"><i class="bi bi-arrow-right-circle"></i> View & Apply</a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Search & Filter Script -->
  <script>
    const searchInput = document.getElementById('job-search');
    const filterSelect = document.getElementById('job-filter');
    const jobCards = document.querySelectorAll('.job-item');

    function filterJobs() {
      const searchText = searchInput.value.toLowerCase();
      const filterCategory = filterSelect.value;

      jobCards.forEach(card => {
        const title = card.querySelector('.card-title').innerText.toLowerCase();
        const category = card.getAttribute('data-category');

        if ((title.includes(searchText)) && (filterCategory === 'all' || category === filterCategory)) {
          card.style.display = '';
        } else {
          card.style.display = 'none';
        }
      });
    }

    searchInput.addEventListener('keyup', filterJobs);
    filterSelect.addEventListener('change', filterJobs);
  </script>

  <!-- CSS for hover effect -->
  
</section>
<section id="support" class="support my-5">
  <div class="container">
    <h2 class="text-center mb-4">Support / Help</h2>

    <!-- FAQ Section -->
    <div class="mb-5">
      <h4>Frequently Asked Questions (FAQs)</h4>
      <div class="accordion" id="faqAccordion">

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
              How do I add a new equipment?
            </button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Click the "Add Equipment" button on the Equipment Management page, fill out the form, and save.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
              How can I edit or delete equipment?
            </button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Use the "Edit" or "Delete" buttons in the equipment table to modify or remove entries.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
              Can I attach manuals or images?
            </button>
          </h2>
          <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes, when adding or editing equipment, you can upload an image or PDF manual.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
              How do I track maintenance history?
            </button>
          </h2>
          <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Maintenance history can be added in the system's maintenance section for each equipment.
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Documentation Section -->
    <div class="mb-5">
      <h4>Documentation</h4>
      <ul class="list-group">
        <li class="list-group-item"><i class="bi bi-file-earmark-text-fill me-2"></i><a href="docs/user-guide.pdf" target="_blank">User Guide PDF</a></li>
        <li class="list-group-item"><i class="bi bi-file-earmark-text-fill me-2"></i><a href="docs/maintenance-guide.pdf" target="_blank">Maintenance Guide PDF</a></li>
        <li class="list-group-item"><i class="bi bi-file-earmark-text-fill me-2"></i><a href="docs/frequently-asked-questions.pdf" target="_blank">FAQ Document PDF</a></li>
      </ul>
    </div>
  </div>
</section>
<section id="contact" class="contact">
    <!-- Contact Section -->
<div class="container mt-5 mb-5" id="contact">
    <h2 class="mb-4 text-center">Contact Us</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm p-4">
          <form id="contact-form">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
            </div>
            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" placeholder="Subject" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100"><i class="bi bi-envelope-fill"></i> Send Message</button>
          </form>
          <div id="form-message" class="mt-3 text-center"></div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Add EmailJS Script -->
  <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
  <script>
    // Initialize EmailJS
    (function(){
      emailjs.init("J3GbEXiwMg2ewoO9s"); // Replace with your EmailJS public key
    })();
  
    // Handle form submission
    document.getElementById("contact-form").addEventListener("submit", function(event){
      event.preventDefault();
  
      // Send email
      emailjs.send("service_srfjcvr","template_u7eisfa",{
        from_name: document.getElementById("name").value,
        from_email: document.getElementById("email").value,
        subject: document.getElementById("subject").value,
        message: document.getElementById("message").value
      })
      .then(function(response){
        document.getElementById("form-message").innerHTML = "<span class='text-success'>Message sent successfully! ✅</span>";
        document.getElementById("contact-form").reset();
      }, function(error){
        document.getElementById("form-message").innerHTML = "<span class='text-danger'>Failed to send message. ❌ Try again later.</span>";
        console.log(error);
      });
    });
  </script>
</section>
<!-- Footer Section -->
<footer class="bg-dark text-white py-3 mt-5">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      &copy; 2026 MyWebsite. All Rights Reserved.
    </div>
    <div>
      <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
      <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
      <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
      <a href="#" class="text-white"><i class="bi bi-youtube"></i></a>
    </div>
  </div>
</footer>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
