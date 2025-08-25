<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Cart</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <?php include 'include/head.php'; ?>
</head>
<body>
    <?php include 'include/preloader.php'; ?>
<?php include 'include/topbar.php'; ?>
<?php include 'include/header.php'; ?>
<div class="container py-5">
    <h2 class="mb-4 text-center">🛒 Your Cart</h2>

    <?php if (!empty($cart)): ?>
        <div class="row">
            <?php
            $grandTotal = 0;
            $cartGrouped = [];

            // Group same product IDs together
            foreach ($cart as $item) {
                $id = $item['id'];
                if (!isset($cartGrouped[$id])) {
                    $cartGrouped[$id] = $item;
                } else {
                    $cartGrouped[$id]['quantity'] += $item['quantity'];
                }
            }

            foreach ($cartGrouped as $item):
                $total = $item['price'] * $item['quantity'];
                $grandTotal += $total;
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                        <p class="card-text">Price: ₹<?= $item['price'] ?></p>
                        <p class="card-text">Quantity: <?= $item['quantity'] ?></p>
                        <p class="card-text text-success">Total: ₹<?= $total ?></p>
                        <form method="post" action="remove_from_cart.php">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-right mt-4">
            <h4><strong>Grand Total: ₹<?= $grandTotal ?></strong></h4>
            <a href="checkout.php" class="btn btn-primary mt-2">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            Your cart is empty.
        </div>
    <?php endif; ?>
</div>
      <?php include 'include/footer.php' ?> 
    

    <?php include 'include/js.php' ?>
</body>
</html>
