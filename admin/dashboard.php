<?php
require_once '../header.php';

// auth check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// get dashboard stats
$total_pizzas = 0;
$pending_orders = 0;
$preparing_orders = 0;
$completed_orders = 0;
$total_revenue = 0.0;

try {
    // total pizzas count
    $stmt = $conn->query("SELECT COUNT(*) FROM pizzas");
    $total_pizzas = $stmt->fetchColumn();

    // pending orders count
    $stmt = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'");
    $pending_orders = $stmt->fetchColumn();

    // preparing orders count
    $stmt = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Preparing'");
    $preparing_orders = $stmt->fetchColumn();

    // completed orders count
    $stmt = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'Completed'");
    $completed_orders = $stmt->fetchColumn();

    // revenue (completed only)
    $stmt = $conn->query("SELECT SUM(total_price) FROM orders WHERE status = 'Completed'");
    $revenue_fetch = $stmt->fetchColumn();
    $total_revenue = $revenue_fetch ? (float)$revenue_fetch : 0.0;

} catch (PDOException $e) {
    die("Database Error fetching metrics: " . $e->getMessage());
}
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar Navigation (3 Columns) -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">shield</span>
                        Admin Panel
                    </h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action active d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">dashboard</span>
                        Dashboard
                    </a>
                    <a href="manage_pizza.php" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">local_pizza</span>
                        Manage Pizzas
                    </a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">receipt_long</span>
                        Manage Orders
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-danger d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">logout</span>
                        Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Content (9 Columns) -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Overview</h2>
                    <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</p>
                </div>
                <div class="text-muted small d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-5">calendar_today</span>
                    <?= date('F d, Y') ?>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="row g-3 mb-5">
                <!-- Total Pizzas Card -->
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card shadow-sm border-0 border-start border-primary border-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-bold small uppercase">Total Pizzas</span>
                                <span class="material-symbols-outlined text-primary fs-3">local_pizza</span>
                            </div>
                            <h3 class="mb-0 fw-bold"><?= $total_pizzas ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Pending Orders Card -->
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card shadow-sm border-0 border-start border-warning border-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-bold small uppercase">Pending</span>
                                <span class="material-symbols-outlined text-warning fs-3">pending_actions</span>
                            </div>
                            <h3 class="mb-0 fw-bold"><?= $pending_orders ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Preparing Orders Card -->
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card shadow-sm border-0 border-start border-info border-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-bold small uppercase">Preparing</span>
                                <span class="material-symbols-outlined text-info fs-3">restaurant</span>
                            </div>
                            <h3 class="mb-0 fw-bold"><?= $preparing_orders ?></h3>
                        </div>
                    </div>
                </div>

                <!-- Completed Revenue Card -->
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card shadow-sm border-0 border-start border-success border-4 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-bold small uppercase">Revenue</span>
                                <span class="material-symbols-outlined text-success fs-3">payments</span>
                            </div>
                            <h3 class="mb-0 fw-bold font-monospace">৳<?= number_format($total_revenue, 2) ?></h3>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

<?php
require_once '../footer.php';
?>
