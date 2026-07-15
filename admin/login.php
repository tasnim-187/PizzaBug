<?php
// include header (resolves paths and starts session)
require_once '../header.php';

// redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // get admin details
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            // verify password (support hash and plain text)
            if ($admin && ($password === $admin['password'] || password_verify($password, $admin['password']))) {
                unset($_SESSION['customer_id']);
                unset($_SESSION['customer_email']);
                
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password!";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white text-center py-4">
                    <span class="material-symbols-outlined display-4 mb-2">lock</span>
                    <h3 class="fw-bold mb-0">Admin Access</h3>
                    <p class="mb-0 small text-light opacity-75">PizzaBug Management Portal</p>
                </div>
                <div class="card-body p-4">
                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                            <span class="material-symbols-outlined">error</span>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST" class="needs-validation">
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold">Username</label>
                            <input type="text" class="form-control form-control-lg" id="username" name="username" placeholder="Enter admin username" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Enter admin password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-danger btn-lg w-100 py-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined">login</span>
                            Login
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <a href="../index.php" class="text-muted small d-flex align-items-center justify-content-center gap-1">
                        <span class="material-symbols-outlined fs-6">arrow_back</span>
                        Back to Customer Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../footer.php';
?>
