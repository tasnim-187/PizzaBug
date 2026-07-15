<?php
require_once '../header.php';

// check admin session
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$success_msg = "";
$error_msg = "";

// toggle stock status
if (isset($_GET['action']) && $_GET['action'] === 'toggle_status' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $conn->prepare("SELECT is_available FROM pizzas WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        $new_status = ($current == 1) ? 0 : 1;
        $stmt = $conn->prepare("UPDATE pizzas SET is_available = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        
        header("Location: manage_pizza.php?success=status");
        exit;
    } catch (PDOException $e) {
        die("Error updating status: " . $e->getMessage());
    }
}

// delete item
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        // get image path
        $stmt = $conn->prepare("SELECT image FROM pizzas WHERE id = ?");
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        
        // unlink image if not default
        if ($img && file_exists('../' . $img) && strpos($img, 'images/') === false) {
            @unlink('../' . $img);
        }
        
        // delete from db
        $stmt = $conn->prepare("DELETE FROM pizzas WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: manage_pizza.php?success=deleted");
        exit;
    } catch (PDOException $e) {
        die("Error deleting pizza: " . $e->getMessage());
    }
}

// add/edit form post handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_pizza'])) {
    $pizza_id = isset($_POST['pizza_id']) ? intval($_POST['pizza_id']) : 0;
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price_small = floatval($_POST['price_small']);
    $price_medium = floatval($_POST['price_medium']);
    $price_large = floatval($_POST['price_large']);
    $is_available = intval($_POST['is_available']);
    
    // validate basic fields
    if (empty($name)) {
        $error_msg = "Pizza name is required.";
    } elseif (empty($description)) {
        $error_msg = "Description is required.";
    } elseif ($price_small <= 0 || $price_medium <= 0 || $price_large <= 0) {
        $error_msg = "Prices must be positive numbers.";
    } else {
        // upload image
        $image_path = "";
        $upload_error = false;
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_name = $_FILES['image']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                // create uploads folder if not exists
                $upload_dir = '../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $new_file_name = uniqid('pizza_', true) . '.' . $file_ext;
                $dest_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $image_path = 'uploads/' . $new_file_name;
                    
                    // unlink old image on update
                    if ($pizza_id > 0) {
                        $stmt = $conn->prepare("SELECT image FROM pizzas WHERE id = ?");
                        $stmt->execute([$pizza_id]);
                        $old_img = $stmt->fetchColumn();
                        if ($old_img && file_exists('../' . $old_img) && strpos($old_img, 'images/') === false) {
                            @unlink('../' . $old_img);
                        }
                    }
                } else {
                    $error_msg = "Failed to save the uploaded image file.";
                    $upload_error = true;
                }
            } else {
                $error_msg = "Invalid file extension. Only JPG, JPEG, PNG, and WEBP images are allowed.";
                $upload_error = true;
            }
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $error_msg = "Error uploading image file. Code: " . $_FILES['image']['error'];
            $upload_error = true;
        }
        
        // save to db if no upload errors
        if (!$upload_error) {
            try {
                if ($pizza_id > 0) {
                    // update query
                    if (!empty($image_path)) {
                        $stmt = $conn->prepare("UPDATE pizzas SET name = ?, description = ?, price_small = ?, price_medium = ?, price_large = ?, image = ?, is_available = ? WHERE id = ?");
                        $stmt->execute([$name, $description, $price_small, $price_medium, $price_large, $image_path, $is_available, $pizza_id]);
                    } else {
                        $stmt = $conn->prepare("UPDATE pizzas SET name = ?, description = ?, price_small = ?, price_medium = ?, price_large = ?, is_available = ? WHERE id = ?");
                        $stmt->execute([$name, $description, $price_small, $price_medium, $price_large, $is_available, $pizza_id]);
                    }
                    header("Location: manage_pizza.php?success=updated");
                    exit;
                } else {
                    // insert query
                    if (empty($image_path)) {
                        $image_path = 'images/default.jpg';
                    }
                    $stmt = $conn->prepare("INSERT INTO pizzas (name, description, price_small, price_medium, price_large, image, is_available) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $description, $price_small, $price_medium, $price_large, $image_path, $is_available]);
                    header("Location: manage_pizza.php?success=added");
                    exit;
                }
            } catch (PDOException $e) {
                $error_msg = "Database Error saving pizza: " . $e->getMessage();
            }
        }
    }
}

// load edit form data
$edit_mode = false;
$edit_pizza = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    try {
        $stmt = $conn->prepare("SELECT * FROM pizzas WHERE id = ?");
        $stmt->execute([$edit_id]);
        $edit_pizza = $stmt->fetch();
        if ($edit_pizza) {
            $edit_mode = true;
        }
    } catch (PDOException $e) {
        die("Error loading edit pizza: " . $e->getMessage());
    }
}

// success msg
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'added') $success_msg = "New Pizza successfully added to the menu!";
    if ($_GET['success'] === 'updated') $success_msg = "Pizza details successfully updated!";
    if ($_GET['success'] === 'deleted') $success_msg = "Pizza successfully deleted from the database!";
    if ($_GET['success'] === 'status') $success_msg = "Pizza availability status successfully toggled!";
}

// get all pizzas
try {
    $stmt = $conn->query("SELECT * FROM pizzas ORDER BY id DESC");
    $pizzas = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error loading pizzas list: " . $e->getMessage());
}
?>

<div class="container my-5">
    <div class="row">
        <!-- sidebar -->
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
                    <a href="manage_pizza.php" class="list-group-item list-group-item-action active d-flex align-items-center gap-2">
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

        <!-- content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold mb-0">Manage Pizza Inventory</h2>
                    <p class="text-muted mb-0">Add, edit, delete, or toggle availability of menu items.</p>
                </div>
            </div>

            <!-- success alert -->
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">check_circle</span>
                        <?= htmlspecialchars($success_msg) ?>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- error alert -->
            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">error</span>
                        <?= htmlspecialchars($error_msg) ?>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- form -->
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-danger"><?= $edit_mode ? 'edit_note' : 'add_circle' ?></span>
                        <?= $edit_mode ? 'Edit Pizza Details' : 'Add New Pizza to Menu' ?>
                    </h5>
                    <?php if ($edit_mode): ?>
                        <a href="manage_pizza.php" class="btn btn-outline-secondary btn-sm">Cancel Edit</a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <form action="manage_pizza.php" method="POST" enctype="multipart/form-data">
                        <!-- hidden id -->
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="pizza_id" value="<?= $edit_pizza['id'] ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <!-- name field -->
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">Pizza Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= $edit_mode ? htmlspecialchars($edit_pizza['name']) : '' ?>" placeholder="e.g. Pepperoni Feast" required>
                            </div>

                            <!-- image upload field -->
                            <div class="col-md-6">
                                <label for="image" class="form-label fw-bold">Pizza Image <?= $edit_mode ? '<span class="text-muted small fw-normal">(Optional if unchanged)</span>' : '<span class="text-danger">*</span>' ?></label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" <?= $edit_mode ? '' : 'required' ?>>
                            </div>

                            <!-- desc field -->
                            <div class="col-12">
                                <label for="description" class="form-label fw-bold">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="2" placeholder="Describe the pizza toppings, crust, sauce and allergen details..." required><?= $edit_mode ? htmlspecialchars($edit_pizza['description']) : '' ?></textarea>
                            </div>

                            <!-- prices fields -->
                            <div class="col-md-4">
                                <label for="price_small" class="form-label fw-bold">Small Price (৳)</label>
                                <input type="number" class="form-control" id="price_small" name="price_small" value="<?= $edit_mode ? floatval($edit_pizza['price_small']) : '' ?>" step="0.01" min="0.01" placeholder="e.g. 12.99" required>
                            </div>
                            <div class="col-md-4">
                                <label for="price_medium" class="form-label fw-bold">Medium Price (৳)</label>
                                <input type="number" class="form-control" id="price_medium" name="price_medium" value="<?= $edit_mode ? floatval($edit_pizza['price_medium']) : '' ?>" step="0.01" min="0.01" placeholder="e.g. 15.99" required>
                            </div>
                            <div class="col-md-4">
                                <label for="price_large" class="form-label fw-bold">Large Price (৳)</label>
                                <input type="number" class="form-control" id="price_large" name="price_large" value="<?= $edit_mode ? floatval($edit_pizza['price_large']) : '' ?>" step="0.01" min="0.01" placeholder="e.g. 18.99" required>
                            </div>

                            <!-- stock status dropdown -->
                            <div class="col-md-4 offset-md-8">
                                <label for="is_available" class="form-label fw-bold">Default Availability</label>
                                <select class="form-select" id="is_available" name="is_available">
                                    <option value="1" <?= ($edit_mode && $edit_pizza['is_available'] == 1) ? 'selected' : '' ?>>Available (In Stock)</option>
                                    <option value="0" <?= ($edit_mode && $edit_pizza['is_available'] == 0) ? 'selected' : '' ?>>Unavailable (Out of Stock)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" name="save_pizza" class="btn btn-danger w-100 mt-4 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined">save</span>
                            <?= $edit_mode ? 'Update Pizza Entry' : 'Save New Pizza' ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- pizza table -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light py-3">
                    <h5 class="mb-0 fw-bold">Current Pizza Inventory</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-3">Image</th>
                                <th class="py-3">Pizza Name</th>
                                <th class="py-3">Description</th>
                                <th class="py-3">Prices (S / M / L)</th>
                                <th class="py-3 text-center">Status</th>
                                <th class="py-3 text-end px-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pizzas) > 0): ?>
                                <?php foreach ($pizzas as $pizza): ?>
                                    <tr>
                                        <td class="px-3">
                                            <img src="<?= htmlspecialchars('../' . $pizza['image']) ?>" alt="<?= htmlspecialchars($pizza['name']) ?>" class="rounded object-fit-cover" style="width: 70px; height: 50px;" onerror="this.src='https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?q=80&w=100&auto=format&fit=crop'">
                                        </td>
                                        <td class="fw-bold"><?= htmlspecialchars($pizza['name']) ?></td>
                                        <td>
                                            <div class="small text-muted text-truncate" style="max-width: 220px;" title="<?= htmlspecialchars($pizza['description']) ?>">
                                                <?= htmlspecialchars($pizza['description']) ?>
                                            </div>
                                        </td>
                                        <td class="font-monospace small">
                                            S: ৳<?= number_format($pizza['price_small'], 2) ?><br>
                                            M: ৳<?= number_format($pizza['price_medium'], 2) ?><br>
                                            L: ৳<?= number_format($pizza['price_large'], 2) ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($pizza['is_available'] == 1): ?>
                                                <a href="manage_pizza.php?action=toggle_status&id=<?= $pizza['id'] ?>" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 py-1 px-2" title="Click to mark as Unavailable">
                                                    <span class="material-symbols-outlined fs-6" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                    In Stock
                                                </a>
                                            <?php else: ?>
                                                <a href="manage_pizza.php?action=toggle_status&id=<?= $pizza['id'] ?>" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 py-1 px-2" title="Click to mark as Available">
                                                    <span class="material-symbols-outlined fs-6">cancel</span>
                                                    Out of Stock
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end px-3">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="manage_pizza.php?edit_id=<?= $pizza['id'] ?>" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-6">edit</span>
                                                    Edit
                                                </a>
                                                <a href="manage_pizza.php?action=delete&id=<?= $pizza['id'] ?>" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" onclick="return confirm('Are you sure you want to delete this pizza? All related order details in previous orders will also be deleted!');">
                                                    <span class="material-symbols-outlined fs-6">delete</span>
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No pizzas registered in the database.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../footer.php';
?>
