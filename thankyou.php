<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if (!$order_id) {
    echo "<p class='alert alert-danger'>Invalid order. <a href='shop.php'>Go back to shop</a></p>";
    include "includes/footer.php";
    exit;
}

// Fetch order from DB
$order_query = mysqli_query($connection, "SELECT * FROM orders WHERE order_id = $order_id");
$order_data = mysqli_fetch_assoc($order_query);

if (!$order_data) {
    echo "<p class='alert alert-danger'>Order not found.</p>";
    include "includes/footer.php";
    exit;
}

// Fetch items
$items_query = mysqli_query($connection, "SELECT * FROM order_items WHERE order_id = $order_id");
?>

<div class="container">
    <h1>Thank you for your order!</h1>
    <p>We have sent a confirmation email to <strong><?php echo htmlspecialchars($order_data['customer_email']); ?></strong></p>

    <h3>Order Summary</h3>
    <p>Order ID: <?php echo $order_id; ?></p>
    <p>Name: <?php echo htmlspecialchars($order_data['customer_name']); ?></p>
    <p>Email: <?php echo htmlspecialchars($order_data['customer_email']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($order_data['customer_phone']); ?></p>
    <p>Total: $<?php echo number_format($order_data['total_amount'], 2); ?></p>

    <h4>Items:</h4>
    <ul>
        <?php while ($item = mysqli_fetch_assoc($items_query)) { ?>
            <li>Product ID: <?php echo $item['product_id']; ?> x <?php echo $item['quantity']; ?> = $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></li>
        <?php } ?>
    </ul>
</div>

<?php include "includes/footer.php"; ?>
