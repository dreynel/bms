<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barangay Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh; /* Full height to allow sticky footer */
  }

  /* Sidebar */
  .sidebar {
    width: 240px;
    min-height: 100vh;
    border-right: 1px solid #dee2e6;
    transition: all 0.3s ease;
    overflow: hidden;
    background: #fff;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050;
  }

  /* Nav links */
  .sidebar .nav-link {
    color: #374151;
    font-weight: 500;
    border-radius: 6px;
    padding: 10px 14px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    white-space: nowrap;
  }
  .sidebar .nav-link i {
    margin-right: 8px;
  }

  .sidebar .nav-link:hover {
    background-color: #f1f5f9;
    color: #0d6efd;
  }
  .sidebar .nav-link.active {
    background-color: #e7f1ff;
    color: #0d6efd;
    border-left: 4px solid #0d6efd;
  }

  /* Navbar */
  .navbar {
    background-color: #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  /* Content */
  .content-wrapper {
    flex: 1;
    margin-left: 240px;
    padding: 20px;
    transition: margin-left 0.3s ease;
  }

  /* Sticky Footer */
  footer {
    background: #fff;
    border-top: 1px solid #dee2e6;
    padding: 12px;
    text-align: center;
    position: sticky;
    bottom: 0;
    z-index: 100;
  }

  /* Mobile adjustments */
  @media (max-width: 991.98px) {
    .sidebar {
      transform: translateX(-100%);
    }
    .sidebar.show {
      transform: translateX(0);
    }
    .content-wrapper {
      margin-left: 0 !important;
    }
    footer {
      margin-left: 0;
    }
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1049;
      display: none;
    }
    .overlay.active {
      display: block;
    }
  }
  </style>


  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar p-3" id="sidebar">
    <div class="d-flex justify-content-center align-items-center mb-4">
      <img src="logo.jpg" alt="Logo" class="img-fluid" style="max-width: 120px; height: auto;">
    </div>
    <small class="text-muted">Management</small>

    <ul class="nav flex-column gap-1 mt-3">
      <li class="nav-item">
        <a href="#" class="nav-link active" onclick="load_dashboard()"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="load_approval()"><i class="bi bi-speedometer2"></i><span>Approval</span></a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="load_residents()"><i class="bi bi-people"></i><span>Residents</span></a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link" onclick="load_documents()"><i class="bi bi-file-earmark-text"></i><span>Documents</span></a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link"  onclick="load_reports()"><i class="bi bi-bar-chart-line"></i><span>Reports</span></a>
      </li>
    </ul>
  </div>

  <!-- Overlay (mobile only) -->
  <div class="overlay" id="overlay"></div>

  <!-- Main Content -->
  <div class="content-wrapper" id="contentWrapper">
    <!-- Top Navbar -->
    <nav class="navbar sticky-top px-4">
      <div class="d-flex w-100 align-items-center">
        <!-- Sidebar toggle for mobile -->
        <button class="btn btn-outline-primary d-lg-none me-3" id="mobileToggle">
          <i class="bi bi-list"></i>
        </button>

        <div class="ms-auto dropdown">
          <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="me-2 fw-semibold">Admin</span>
            <img src="https://via.placeholder.com/40" class="rounded-circle" alt="profile">
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Content -->
    <div class="content mt-3" id="mainContent">
    </div>
  </div>

  <!-- Sticky Footer -->
  <footer>
    <small>&copy; 2025 Barangay System. All rights reserved.</small>
  </footer>
  
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    const sidebar = document.getElementById('sidebar');
    const mobileToggle = document.getElementById('mobileToggle');
    const overlay = document.getElementById('overlay');

    // Mobile toggle open
    mobileToggle.addEventListener('click', () => {
      sidebar.classList.add('show');
      overlay.classList.add('active');
    });

    // Close sidebar when overlay is clicked
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('show');
      overlay.classList.remove('active');
    });

    $(".nav .nav-item").on("click", ".nav-link", function(){
      $(".nav .nav-item .nav-link").removeClass("active");
      $(this).addClass("active");
    })

  </script>


  <script>
    $(document).ready(function(){
      load_dashboard();
      // load_residents();
      // load_documents();
      // load_reports();
    })

    function load_dashboard(){
      $("#mainContent").load("dashboard.php");
    }

     function load_approval(){
      $("#mainContent").load("approval.php");
    }

    function load_residents(){
      $("#mainContent").load("residents.php");
    }

    function load_documents(){
      $("#mainContent").load("documents.php");
    }


    function load_reports(){
      $("#mainContent").load("reports.php");
    }

  </script>

</body>
</html>
