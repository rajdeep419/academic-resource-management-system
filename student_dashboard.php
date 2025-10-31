<?php
session_start();
include 'db.php';

// ✅ Student login check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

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

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🎓 Student Panel</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link active" href="student_dashboard.php">Dashboard</a>
      <a class="nav-link" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<!-- ✅ Main Content -->
<div class="container mt-5">
  <marquee behavior="alternate" direction="right" scrollamount="6" style="font-size: 30px; color: #0d6efd; font-weight: 600; margin-bottom: 20px;">
    👋 Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
</marquee>

  <div class="row justify-content-center mt-5">
  <!-- My Profile -->
  <div class="col-md-3 mb-4">
    <a href="profile.php" class="text-decoration-none">
      <div class="card shadow-sm text-center p-4 border-0 h-100">
        <img src="https://cdn-icons-png.flaticon.com/512/1077/1077063.png" alt="Profile" width="60" class="mx-auto mb-3">
        <h5 class="fw-bold text-dark">My Profile</h5>
        <p class="text-muted mb-0">View & update your profile</p>
      </div>
    </a>
  </div>

  <!-- View Attendance -->
  <div class="col-md-3 mb-4">
    <a href="view_attendance.php" class="text-decoration-none">
      <div class="card shadow-sm text-center p-4 border-0 h-100">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135789.png" alt="Attendance" width="60" class="mx-auto mb-3">
        <h5 class="fw-bold text-dark">View Attendance</h5>
        <p class="text-muted mb-0">Check your attendance record</p>
      </div>
    </a>
  </div>

  <!-- View Marks -->
  <div class="col-md-3 mb-4">
    <a href="view_marks.php" class="text-decoration-none">
      <div class="card shadow-sm text-center p-4 border-0 h-100">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828640.png" alt="Marks" width="60" class="mx-auto mb-3">
        <h5 class="fw-bold text-dark">View Marks</h5>
        <p class="text-muted mb-0">See your exam performance</p>
      </div>
    </a>
  </div>

  <!-- View Materials -->
  <div class="col-md-3 mb-4">
    <a href="student_view_materials.php" class="text-decoration-none">
      <div class="card shadow-sm text-center p-4 border-0 h-100">
        <img src="https://cdn-icons-png.flaticon.com/512/2991/2991108.png" alt="Materials" width="60" class="mx-auto mb-3">
        <h5 class="fw-bold text-dark">View Materials</h5>
        <p class="text-muted mb-0">Access uploaded study files</p>
      </div>
    </a>
  </div>

  <!-- ✅ View Notices (Fixed card) -->
  <div class="col-md-3 mb-4">
    <a href="view_notice.php" class="text-decoration-none">
      <div class="card shadow-sm text-center p-4 border-0 h-100">
        <img src="https://cdn-icons-png.flaticon.com/512/1827/1827349.png" alt="Notices" width="60" class="mx-auto mb-3">
        <h5 class="fw-bold text-dark">View Notices</h5>
        <p class="text-muted mb-0">Check college notices & announcements</p>
      </div>
    </a>
  </div>
</div>

<!-- ✅ Footer -->
<div class="footer mt-5 mb-4">
  <p>© <?= date('Y') ?> Academic Resource Management System | All Rights Reserved</p>
</div>

</body>
</html>
