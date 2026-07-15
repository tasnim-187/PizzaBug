<?php
// path helper for admin vs frontend folders
$is_admin_path = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false);
$base_path = $is_admin_path ? '../' : '';

// include db connection
if (file_exists($base_path . 'db.php')) {
    require_once $base_path . 'db.php';
} else {
    require_once 'db.php';
}

// count total items in cart
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PizzaBug - Fresh Pizza, Fast Service</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .material-symbols-outlined {
            vertical-align: middle;
        }
        .pizza-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e1e3e4;
        }
        .pizza-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        .btn-pizza-primary {
            background-color: #0d6efd;
            color: #fff;
        }
        .btn-pizza-primary:hover {
            background-color: #0b5ed7;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base_path ?>index.php">
            <span class="material-symbols-outlined">local_pizza</span>
            PizzaBug
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= $base_path ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_path ?>index.php#menu">Menu</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['customer_id'])): ?>
                    <div class="dropdown">
                        <a href="#" class="btn btn-outline-light d-flex align-items-center gap-1 dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="material-symbols-outlined">account_circle</span>
                            Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><span class="dropdown-item-text text-muted small"><?= htmlspecialchars($_SESSION['customer_email']) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= $base_path ?>logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= $base_path ?>login.php" class="btn btn-outline-light d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined">login</span>
                        Login
                    </a>
                <?php endif; ?>

                <a href="<?= $base_path ?>cart.php" class="btn btn-outline-light d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Cart
                    <span class="badge bg-white text-danger rounded-pill cart-badge-count <?= $cart_count > 0 ? '' : 'd-none' ?>"><?= $cart_count ?></span>
                </a>
                
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <a href="<?= $base_path ?>admin/dashboard.php" class="btn btn-dark d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined">dashboard</span>
                        Admin Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?= $base_path ?>admin/login.php" class="btn btn-outline-light d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined">lock</span>
                        Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
