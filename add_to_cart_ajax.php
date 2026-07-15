<?php
require_once 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['customer_id'])) {
        echo json_encode(['success' => false, 'require_login' => true]);
        exit;
    }

    $pizza_id = isset($_POST['pizza_id']) ? intval($_POST['pizza_id']) : 0;
    $size = isset($_POST['size']) ? trim($_POST['size']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($pizza_id > 0 && $quantity > 0 && in_array($size, ['Small', 'Medium', 'Large'])) {
        $stmt = $conn->prepare("SELECT * FROM pizzas WHERE id = ? AND is_available = 1");
        $stmt->execute([$pizza_id]);
        $pizza = $stmt->fetch();

        if ($pizza) {
            $price = 0.0;
            if ($size === 'Small') $price = $pizza['price_small'];
            elseif ($size === 'Medium') $price = $pizza['price_medium'];
            elseif ($size === 'Large') $price = $pizza['price_large'];

            $cart_key = $pizza_id . '-' . $size;

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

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

            $cart_count = 0;
            foreach ($_SESSION['cart'] as $item) {
                $cart_count += $item['quantity'];
            }

            echo json_encode(['success' => true, 'cart_count' => $cart_count]);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}
?>
