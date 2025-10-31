<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: index.php');
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Faculty Dashboard | Academic Resource Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #6a8defff, #e8f0ff);
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background: #0d6efd;
    }
    .navbar-brand {
      font-weight: 600;
    }
    .nav-link {
      color: white !important;
      font-weight: 600;
      margin-right: 10px;
      transition: 0.3s;
    }
    .nav-link:hover {
      background-color: rgba(255,255,255,0.2);
      border-radius: 6px;
    }
    .card {
      transition: all 0.3s ease;
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .card i {
      font-size: 2rem;
      color: #0d6efd;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Faculty Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="faculty_dashboard.php"><i class="bi bi-house-door"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_material.php"><i class="bi bi-cloud-arrow-up"></i> Upload Material</a></li>
        <li class="nav-item"><a class="nav-link" href="view_materials.php"><i class="bi bi-folder2-open"></i> View Materials</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_marks.php"><i class="bi bi-pencil-square"></i> Upload Marks</a></li>
        <li class="nav-item"><a class="nav-link" href="upload_attendance.php"><i class="bi bi-calendar-check"></i> Upload Attendance</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <marquee behavior="alternate" direction="right" scrollamount="6" style="font-size: 30px; color: #0d6efd; font-weight: 600; margin-bottom: 20px;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
</marquee>

  <div class="row g-4 text-center">
  <div class="col-md-3 col-sm-6">
    <a href="upload_material.php" class="text-decoration-none">
      <div class="card p-4">
        <i class="bi bi-upload"></i>
        <h6 class="mt-3 fw-semibold">Upload Material</h6>
      </div>
    </a>
  </div>

  <div class="col-md-3 col-sm-6">
    <a href="view_materials.php" class="text-decoration-none">
      <div class="card p-4">
        <i class="bi bi-folder2-open"></i>
        <h6 class="mt-3 fw-semibold">View Materials</h6>
      </div>
    </a>
  </div>

  <div class="col-md-3 col-sm-6">
    <a href="upload_marks.php" class="text-decoration-none">
      <div class="card p-4">
        <i class="bi bi-pencil-square"></i>
        <h6 class="mt-3 fw-semibold">Upload Marks</h6>
      </div>
    </a>
  </div>

  <div class="col-md-3 col-sm-6">
    <a href="upload_attendance.php" class="text-decoration-none">
      <div class="card p-4">
        <i class="bi bi-calendar-check"></i>
        <h6 class="mt-3 fw-semibold">Upload Attendance</h6>
      </div>
    </a>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
