<?php
// db connect
require_once 'db.php';

// redirect if not post or cart empty
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$table_number_raw = isset($_POST['table_number']) ? trim($_POST['table_number']) : '';

// check table number
if ($table_number_raw === '') {
    header("Location: cart.php?error=empty_table");
    exit;
}

$table_number = intval($table_number_raw);
if ($table_number < 1 || $table_number > 50) {
    header("Location: cart.php?error=invalid_table");
    exit;
}

// total cart price
$total_price = 0.0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

$order_placed = false;
$order_id = 0;
$error_message = "";

try {
    // start transaction
    $conn->beginTransaction();

    // insert order
    $stmt = $conn->prepare("INSERT INTO orders (table_number, total_price, status) VALUES (?, ?, 'Pending')");
    $stmt->execute([$table_number, $total_price]);
    
    // get last order id
    $order_id = $conn->lastInsertId();

    // insert details
    $stmtDetails = $conn->prepare("INSERT INTO order_details (order_id, pizza_id, size, quantity, unit_price) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($_SESSION['cart'] as $item) {
        $stmtDetails->execute([
            $order_id,
            $item['pizza_id'],
            $item['size'],
            $item['quantity'],
            $item['price']
        ]);
    }

    // commit
    $conn->commit();
    $order_placed = true;

    // clear cart session
    unset($_SESSION['cart']);

} catch (Exception $e) {
    // rollback if db fails
    $conn->rollBack();
    $order_placed = false;
    $error_message = $e->getMessage();
}

// layout header
require_once 'header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <?php if ($order_placed): ?>
                <!-- success view -->
                <div class="card shadow border-0 text-center p-4">
                    <div class="card-body">
                        <div class="text-success mb-3">
                            <span class="material-symbols-outlined display-1" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <h2 class="card-title fw-bold text-success mb-2">Order Placed Successfully!</h2>
                        <p class="text-muted mb-4">Your order has been sent to the kitchen. Please wait at your table.</p>
                        
                        <div class="bg-light rounded p-4 mb-4 text-start">
                            <h5 class="fw-bold mb-3 border-bottom pb-2">Receipt Summary</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Order ID:</span>
                                <span class="fw-bold text-primary">#<?= $order_id ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Table Number:</span>
                                <span class="fw-bold">Table <?= htmlspecialchars($table_number) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Status:</span>
                                <span class="badge bg-warning text-dark fw-bold">Pending</span>
                            </div>
                            <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                                <span class="h5 fw-bold">Grand Total:</span>
                                <span class="h5 fw-bold text-danger font-monospace">৳<?= number_format($total_price, 2) ?></span>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <a href="index.php" class="btn btn-danger btn-lg py-3 d-flex align-items-center justify-content-center gap-2">
                                <span class="material-symbols-outlined">restaurant_menu</span>
                                Order More Pizzas
                            </a>
                            <small class="text-muted mt-2">Please memorize your Order ID (#<?= $order_id ?>) for any reference.</small>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- error view -->
                <div class="card shadow border-0 text-center p-4">
                    <div class="card-body">
                        <div class="text-danger mb-3">
                            <span class="material-symbols-outlined display-1">error</span>
                        </div>
                        <h2 class="card-title fw-bold text-danger mb-2">Order Placement Failed</h2>
                        <p class="text-muted mb-4">An error occurred while processing your order in the database.</p>
                        
                        <div class="alert alert-danger mb-4 text-start font-monospace small">
                            <?= htmlspecialchars($error_message) ?>
                        </div>

                        <a href="cart.php" class="btn btn-primary btn-lg py-3 d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Back to Cart
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// layout footer
require_once 'footer.php';
?>
