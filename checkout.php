<?php
session_start();
include 'config.php'; // DB connection

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<script> alert('Cart is empty!'); window.location='cart.php'; </script>";
    exit;
}

$success = false;
$error = '';

// Agar form submit hua hai toh data save karo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$customer_name || !$mobile || !$email || !$address) {
        $error = "Please fill all fields.";
    } else {
        // Calculate grand total
        $grandTotal = 0;
        foreach ($cart as $item) {
            $grandTotal += $item['price'] * $item['quantity'];
        }

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, mobile, email, address, total_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssd", $customer_name, $mobile, $email, $address, $grandTotal);
        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;
            $stmt->close();

            // Insert order items
            $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?)");

            foreach ($cart as $item) {
                $pid = $item['id'];
                $pname = $item['name'];
                $price = $item['price'];
                $qty = $item['quantity'];
                $total_price = $price * $qty;
                $stmt_item->bind_param("iisdid", $order_id, $pid, $pname, $price, $qty, $total_price);
                $stmt_item->execute();
            }
            $stmt_item->close();

            // Clear cart
            unset($_SESSION['cart']);
            $success = true;
        } else {
            $error = "Order could not be placed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <?php include 'include/head.php'; ?>
</head>
<body>
<?php include 'include/topbar.php'; ?>
<?php include 'include/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Checkout</h2>

    <?php if ($success): ?>
        <div class="alert alert-success text-center">
            <h4>Thank you! Your order has been placed successfully.</h4>
            <a href="index.php" class="btn btn-primary mt-3">Go to Home</a>
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <form method="POST" autocomplete="off" novalidate>
                    <div class="mb-3">
                        <label>Name *</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mobile *</label>
                        <input type="tel" name="mobile" pattern="[0-9]{10}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Address *</label>
                        <textarea name="address" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Place Order</button>
                </form>
            </div>

            <div class="col-md-6">
                <h4>Order Summary</h4>
                <ul class="list-group">
                    <?php
                    $grandTotal = 0;
                    foreach ($cart as $item):
                        $total = $item['price'] * $item['quantity'];
                        $grandTotal += $total;
                    ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?>
                        <span>₹<?= number_format($total, 2) ?></span>
                    </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between fw-bold">
                        Grand Total
                        <span>₹<?= number_format($grandTotal, 2) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'include/footer.php'; ?>
<?php include 'include/js.php'; ?>

</body>
</html>
