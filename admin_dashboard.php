<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Academic Resource Management System</title>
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
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse justify-content-end" id="nav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php"><i class="bi bi-house-door"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_students.php"><i class="bi bi-people"></i> Manage Students</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_faculty.php"><i class="bi bi-person-badge"></i> Manage Faculty</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_courses.php"><i class="bi bi-book"></i> Manage Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_notices.php"><i class="bi bi-megaphone"></i> Notices</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
   <marquee behavior="alternate" direction="right" scrollamount="6" style="font-size: 30px; color: #0d6efd; font-weight: 600; margin-bottom: 20px;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
</marquee>
  <div class="row g-4">
    <div class="col-md-3"><a href="manage_students.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-people-fill"></i><h5 class="mt-3">Manage Students</h5></div></a></div>
    <div class="col-md-3"><a href="manage_faculty.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-person-badge-fill"></i><h5 class="mt-3">Manage Faculty</h5></div></a></div>
    <div class="col-md-3"><a href="manage_courses.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-book-half"></i><h5 class="mt-3">Manage Courses</h5></div></a></div>
    <div class="col-md-3"><a href="manage_notices.php" class="text-decoration-none"><div class="card p-4 text-center"><i class="bi bi-megaphone-fill"></i><h5 class="mt-3">Manage Notices</h5></div></a></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
