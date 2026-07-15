<?php
require_once '../header.php';

// auth check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = isset($_POST['status']) ? trim($_POST['status']) : '';
    
    if (in_array($new_status, ['Pending', 'Preparing', 'Served', 'Completed'])) {
        try {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            header("Location: manage_orders.php?success=1");
            exit;
        } catch (PDOException $e) {
            die("Error updating order status: " . $e->getMessage());
        }
    }
}

// load all orders
try {
    $stmt = $conn->query("SELECT * FROM orders ORDER BY order_time DESC");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error loading orders: " . $e->getMessage());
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
                    <a href="dashboard.php" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">dashboard</span>
                        Dashboard
                    </a>
                    <a href="manage_pizza.php" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">local_pizza</span>
                        Manage Pizzas
                    </a>
                    <a href="manage_orders.php" class="list-group-item list-group-item-action active d-flex align-items-center gap-2">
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

        <!-- Main Content Area (9 Columns) -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Customer Dine-In Orders</h2>
                    <p class="text-muted mb-0">Monitor active orders, view details, and manage fulfillment workflow.</p>
                </div>
            </div>

            <!-- Success Alert -->
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">check_circle</span>
                        Order status successfully updated!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Orders Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0 fw-bold">Active Orders List</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3">Order ID</th>
                                <th class="py-3">Table No</th>
                                <th class="py-3 text-start">Order Time</th>
                                <th class="py-3">Total Price</th>
                                <th class="py-3" style="width: 180px;">Status</th>
                                <th class="py-3 text-end px-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $modals_html = ''; ?>
                            <?php if (count($orders) > 0): ?>
                                <?php foreach ($orders as $order): 
                                    // Set badge color depending on status
                                    $badge_class = 'bg-warning text-dark';
                                    if ($order['status'] === 'Preparing') $badge_class = 'bg-info text-dark';
                                    if ($order['status'] === 'Served') $badge_class = 'bg-primary';
                                    if ($order['status'] === 'Completed') $badge_class = 'bg-success';
                                ?>
                                    <tr>
                                        <td class="fw-bold text-danger">#<?= $order['id'] ?></td>
                                        <td>
                                            <span class="badge bg-secondary fs-6">Table <?= htmlspecialchars($order['table_number']) ?></span>
                                        </td>
                                        <td class="text-start font-monospace small">
                                            <?= date('Y-m-d H:i:s', strtotime($order['order_time'])) ?>
                                        </td>
                                        <td class="font-monospace fw-bold">৳<?= number_format($order['total_price'], 2) ?></td>
                                        <td>
                                            <form action="manage_orders.php" method="POST" class="d-flex align-items-center gap-1">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-bold <?= $order['status'] === 'Completed' ? 'border-success text-success' : '' ?>">
                                                    <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="Preparing" <?= $order['status'] === 'Preparing' ? 'selected' : '' ?>>Preparing</option>
                                                    <option value="Served" <?= $order['status'] === 'Served' ? 'selected' : '' ?>>Served</option>
                                                    <option value="Completed" <?= $order['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="text-end px-3">
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#detailsModal<?= $order['id'] ?>">
                                                <span class="material-symbols-outlined fs-6">receipt</span>
                                                View Details
                                            </button>
                                        </td>
                                    </tr>

                                    <?php ob_start(); ?>
                                    <!-- Details Modal for this Order -->
                                    <div class="modal fade" id="detailsModal<?= $order['id'] ?>" tabindex="-1" aria-labelledby="detailsModalLabel<?= $order['id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content text-start">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title fw-bold" id="detailsModalLabel<?= $order['id'] ?>">Order Details - #<?= $order['id'] ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <strong>Table Number:</strong> Table <?= htmlspecialchars($order['table_number']) ?><br>
                                                        <strong>Order Time:</strong> <?= date('Y-m-d H:i:s', strtotime($order['order_time'])) ?><br>
                                                        <strong>Status:</strong> <span class="badge <?= $badge_class ?>"><?= $order['status'] ?></span>
                                                    </div>
                                                    
                                                    <h6 class="fw-bold border-bottom pb-2">Ordered Pizzas</h6>
                                                    
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-hover align-middle">
                                                            <thead>
                                                                <tr class="table-light">
                                                                    <th>Pizza</th>
                                                                    <th class="text-center">Size</th>
                                                                    <th class="text-center">Qty</th>
                                                                    <th class="text-end">Unit Price</th>
                                                                    <th class="text-end">Subtotal</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php 
                                                                // load order items
                                                                $stmtDetails = $conn->prepare("
                                                                    SELECT od.*, p.name 
                                                                    FROM order_details od 
                                                                    LEFT JOIN pizzas p ON od.pizza_id = p.id 
                                                                    WHERE od.order_id = ?
                                                                ");
                                                                $stmtDetails->execute([$order['id']]);
                                                                $details = $stmtDetails->fetchAll();
                                                                
                                                                foreach ($details as $detail): 
                                                                    $item_subtotal = $detail['unit_price'] * $detail['quantity'];
                                                                ?>
                                                                    <tr>
                                                                        <td><?= htmlspecialchars($detail['name'] ?? 'Deleted Pizza') ?></td>
                                                                        <td class="text-center small"><?= htmlspecialchars($detail['size']) ?></td>
                                                                        <td class="text-center"><?= intval($detail['quantity']) ?></td>
                                                                        <td class="text-end font-monospace">৳<?= number_format($detail['unit_price'], 2) ?></td>
                                                                        <td class="text-end font-monospace fw-bold">৳<?= number_format($item_subtotal, 2) ?></td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                                                        <span class="h5 fw-bold">Grand Total:</span>
                                                        <span class="h5 fw-bold text-danger font-monospace">৳<?= number_format($order['total_price'], 2) ?></span>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $modals_html .= ob_get_clean(); ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No customer orders found in the database.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?= $modals_html ?? '' ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../footer.php';
?>
