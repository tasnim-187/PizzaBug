<?php
// DB connection & session start
require_once 'db.php';

// handle add to cart
$success_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    // redirect if not logged in
    if (!isset($_SESSION['customer_id'])) {
        header("Location: login.php?redirect=index.php");
        exit;
    }

    $pizza_id = intval($_POST['pizza_id']);
    $size = isset($_POST['size']) ? trim($_POST['size']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // validate inputs
    if ($quantity > 0 && in_array($size, ['Small', 'Medium', 'Large'])) {
        // load pizza details
        $stmt = $conn->prepare("SELECT * FROM pizzas WHERE id = ? AND is_available = 1");
        $stmt->execute([$pizza_id]);
        $pizza = $stmt->fetch();

        if ($pizza) {
            // check size price
            $price = 0.0;
            if ($size === 'Small') {
                $price = $pizza['price_small'];
            } elseif ($size === 'Medium') {
                $price = $pizza['price_medium'];
            } elseif ($size === 'Large') {
                $price = $pizza['price_large'];
            }

            // unique key for cart
            $cart_key = $pizza_id . '-' . $size;

            // init cart if empty
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // save to session
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'pizza_id' => $pizza_id,
                    'name' => $pizza['name'],
                    'size' => $size,
                    'quantity' => $quantity,
                    'price' => $price,
                    'image' => $pizza['image']
                ];
            }

            header("Location: index.php?added=1#menu");
            exit;
        }
    }
}

// get available pizzas
try {
    $stmt = $conn->query("SELECT * FROM pizzas WHERE is_available = 1 ORDER BY id DESC");
    $pizzas = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error loading pizzas: " . $e->getMessage());
}

// header
require_once 'header.php';
?>

<!-- Hero Section -->
<div class="bg-light py-5 mb-5 border-bottom">
    <div class="container py-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-4 fw-bold mb-3">Welcome to <span class="text-danger">PizzaBug</span></h1>
                <h3 class="h3 text-secondary mb-4">Fresh Pizza. Fast Dine-In Service.</h3>
                <p class="lead text-muted mb-4">
                    Enjoy hot, freshly baked pizzas made just for you. Choose your favorite flavors, enter your table number, and we will bring it right to you.
                </p>
                <a href="#menu" class="btn btn-danger btn-lg px-4 py-2 d-inline-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    View Our Menu
                </a>
            </div>
            <div class="col-lg-6">
                <img src="images/hero_pizza.jpg" alt="Tasty Gourmet Pizza" class="img-fluid rounded shadow-sm" onerror="this.src='https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=800&auto=format&fit=crop'">
            </div>
        </div>
    </div>
</div>

<!-- Main Menu Section -->
<div class="container my-5" id="menu">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Signature Menu</h2>
        <div class="bg-danger mx-auto rounded" style="width: 60px; height: 4px;"></div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                Pizza successfully added to your cart!
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Menu Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php if (count($pizzas) > 0): ?>
            <?php foreach ($pizzas as $pizza): ?>
                <div class="col">
                    <div class="card h-100 pizza-card shadow-sm">
                        <!-- Pizza Image -->
                        <div style="height: 220px; overflow: hidden; position: relative;">
                            <img src="<?= htmlspecialchars($pizza['image']) ?>" class="card-img-top w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($pizza['name']) ?>" onerror="this.src='https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?q=80&w=800&auto=format&fit=crop'">
                            <!-- Category Badge -->
                            <span class="position-absolute top-0 end-0 m-3 badge bg-danger fs-6">
                                ৳<?= number_construct($pizza['price_small']) ?>
                            </span>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($pizza['name']) ?></h5>
                                <p class="card-text text-muted small"><?= htmlspecialchars($pizza['description']) ?></p>
                            </div>
                            
                            <!-- Prices Display -->
                            <div class="my-3 border-top border-bottom py-2 bg-light rounded text-center">
                                <div class="row g-0">
                                    <div class="col-4 border-end">
                                        <div class="small text-muted font-monospace">Small</div>
                                        <div class="fw-bold text-dark">৳<?= number_format($pizza['price_small'], 2) ?></div>
                                    </div>
                                    <div class="col-4 border-end">
                                        <div class="small text-muted font-monospace">Medium</div>
                                        <div class="fw-bold text-dark">৳<?= number_format($pizza['price_medium'], 2) ?></div>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted font-monospace">Large</div>
                                        <div class="fw-bold text-dark">৳<?= number_format($pizza['price_large'], 2) ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Form -->
                            <form onsubmit="addToCart(event, this)">
                                <input type="hidden" name="pizza_id" value="<?= $pizza['id'] ?>">
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-8">
                                        <select class="form-select" name="size" required>
                                            <option value="Small">Small (৳<?= number_format($pizza['price_small'], 2) ?>)</option>
                                            <option value="Medium" selected>Medium (৳<?= number_format($pizza['price_medium'], 2) ?>)</option>
                                            <option value="Large">Large (৳<?= number_format($pizza['price_large'], 2) ?>)</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" class="form-control" name="quantity" value="1" min="1" max="20" required>
                                    </div>
                                </div>
                                
                                <button type="submit" name="add_to_cart" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2">
                                    <span class="material-symbols-outlined">add_shopping_cart</span>
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">
                <span class="material-symbols-outlined display-1 text-muted">sentiment_dissatisfied</span>
                <h4 class="mt-3 text-muted">No pizzas available at the moment.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Helper logic to format numbers in case function not matching
function number_construct($num) {
    return number_format((float)$num, 2);
}

?>
<script>
function addToCart(event, form) {
    event.preventDefault();
    const formData = new FormData(form);
    
    const btn = form.querySelector('button[type="submit"]');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
    btn.disabled = true;

    fetch('add_to_cart_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        
        if (data.require_login) {
            window.location.href = 'login.php?redirect=index.php';
        } else if (data.success) {
            const badges = document.querySelectorAll('.cart-badge-count');
            badges.forEach(badge => {
                badge.textContent = data.cart_count;
                badge.classList.remove('d-none');
            });
            
            showToast('Pizza added to cart successfully!');
        } else {
            alert(data.message || 'Failed to add item to cart.');
        }
    })
    .catch(error => {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        alert('An error occurred.');
    });
}

function showToast(message) {
    const toastHtml = `
        <div class="toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 m-3 shadow" role="alert" aria-live="assertive" aria-atomic="true" id="cartToast" style="z-index: 1050;">
          <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2 fw-bold">
              <span class="material-symbols-outlined">check_circle</span>
              ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
    `;
    let toastEl = document.getElementById('cartToast');
    if (toastEl) toastEl.remove();
    document.body.insertAdjacentHTML('beforeend', toastHtml);
    toastEl = document.getElementById('cartToast');
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>
<?php
// Include footer layout
require_once 'footer.php';
?>
