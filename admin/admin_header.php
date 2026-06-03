<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php'); exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
$admin_name = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - DriveZone</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- Top Navbar -->
<div class="admin-navbar">
    <a href="dashboard.php" class="brand"><i class="bi bi-car-front-fill"></i> Drive<span>Zone</span> Admin</a>
    <div class="nav-links">
        <span style="color:#aaa;">Welcome, <strong style="color:white;"><?php echo htmlspecialchars($admin_name); ?></strong></span>
        <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View Site</a>
        <a href="logout.php" style="color:#dc3545;"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</div>

<div class="admin-wrapper">
<!-- Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-heading">Main</div>
    <a href="dashboard.php" class="<?php if($current_page=='dashboard.php') echo 'active'; ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <div class="sidebar-heading">Cars</div>
    <a href="add_car.php" class="<?php if($current_page=='add_car.php') echo 'active'; ?>">
        <i class="bi bi-plus-circle"></i> Add New Car
    </a>
    <a href="manage_cars.php" class="<?php if($current_page=='manage_cars.php') echo 'active'; ?>">
        <i class="bi bi-car-front"></i> Manage Cars
    </a>
    <div class="sidebar-heading">Customers</div>
    <a href="view_bookings.php" class="<?php if($current_page=='view_bookings.php') echo 'active'; ?>">
        <i class="bi bi-calendar-check"></i> Bookings
    </a>
    <a href="view_enquiries.php" class="<?php if($current_page=='view_enquiries.php') echo 'active'; ?>">
        <i class="bi bi-chat-left-text"></i> Feedback / Enquiries
    </a>
    <a href="view_customers.php" class="<?php if($current_page=='view_customers.php') echo 'active'; ?>">
        <i class="bi bi-people-fill"></i> Registered Customers
    </a>
</div>

<!-- Main Content -->
<div class="admin-content">
