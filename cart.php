<?php
// db connection and start session
require_once 'db.php';

// check if user logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php?redirect=cart.php");
    exit;
}

// delete item
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['key'])) {
    $key = trim($_GET['key']);
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: cart.php?removed=1");
    exit;
}

// calculate total price
$grand_total = 0.0;
$item_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $grand_total += $item['price'] * $item['quantity'];
        $item_count += $item['quantity'];
    }
}

// navbar
require_once 'header.php';
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Your Order Cart</h2>
        <div class="bg-danger mx-auto rounded" style="width: 60px; height: 4px;"></div>
    </div>

    <!-- messages -->
    <?php if (isset($_GET['removed']) && $_GET['removed'] == 1): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">delete</span>
                Item removed from your cart.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'empty_table'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">error</span>
                Table number is required to place a dine-in order.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($_GET['error']) && $_GET['error'] === 'invalid_table'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">error</span>
                Please enter a valid table number (between 1 and 50).
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>


    <div class="row">
        <?php if (!empty($_SESSION['cart'])): ?>
            <!-- cart item table -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light border-bottom py-3">
                        <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            Items Details
                        </h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-3">Pizza</th>
                                    <th class="py-3 text-center">Size</th>
                                    <th class="py-3 text-center" style="width: 120px;">Quantity</th>
                                    <th class="py-3 text-end">Price</th>
                                    <th class="py-3 text-end">Subtotal</th>
                                    <th class="py-3 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $key => $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                ?>
                                    <tr>
                                        <td class="px-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="rounded object-fit-cover" style="width: 60px; height: 45px;" onerror="this.src='https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?q=80&w=100&auto=format&fit=crop'">
                                                <div class="fw-bold"><?= htmlspecialchars($item['name']) ?></div>
                                            </div>
                                        </td>
                                        <td class="text-center font-monospace small">
                                            <span class="badge bg-secondary"><?= htmlspecialchars($item['size']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?= intval($item['quantity']) ?>
                                        </td>
                                        <td class="text-end font-monospace">৳<?= number_format($item['price'], 2) ?></td>
                                        <td class="text-end font-monospace fw-bold">৳<?= number_format($subtotal, 2) ?></td>
                                        <td class="text-center">
                                            <a href="cart.php?action=remove&key=<?= urlencode($key) ?>" class="btn btn-outline-danger btn-sm rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Remove Item">
                                                <span class="material-symbols-outlined fs-6">delete</span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- order total and checkout form -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 85px;">
                    <div class="card-header bg-light border-bottom py-3">
                        <h5 class="mb-0 fw-bold">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Items:</span>
                            <span class="fw-bold"><?= $item_count ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4 pb-2 border-bottom">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-bold font-monospace">৳<?= number_format($grand_total, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 fw-bold mb-0">Grand Total:</span>
                            <span class="h4 fw-bold text-danger mb-0 font-monospace">৳<?= number_format($grand_total, 2) ?></span>
                        </div>

                        <!-- checkout submit -->
                        <form action="place_order.php" method="POST" class="needs-validation">
                            <div class="mb-4">
                                <label for="table_number" class="form-label fw-bold d-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined fs-5">chair_alt</span>
                                    Table Number <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control form-control-lg text-center" id="table_number" name="table_number" placeholder="e.g. 5" min="1" max="50" required>
                                <div class="form-text">Please enter your dine-in table number to place the order.</div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 py-3 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                Place Dine-In Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- empty cart display -->
            <div class="col-12 text-center py-5">
                <span class="material-symbols-outlined display-1 text-muted">shopping_cart_off</span>
                <h3 class="mt-4 fw-bold text-secondary">Your Cart is Empty</h3>
                <p class="text-muted mb-4">You have not added any pizzas to your cart yet.</p>
                <a href="index.php#menu" class="btn btn-danger btn-lg px-4 d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    Go to Pizza Menu
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// footer
require_once 'footer.php';
?>
