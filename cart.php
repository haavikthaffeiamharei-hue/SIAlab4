<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";
require_once __DIR__ . '/admin/includes/ecommerce/Product.php';

// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    $product = new Product($connection);
    $result = $product->find($product_id);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'product_id' => $row['product_id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'quantity' => $quantity
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

// Remove product
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// Clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}

// Update quantities
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = (int)$quantity;
        }
    }
    header("Location: cart.php");
    exit;
}
?>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header">Shopping Cart</h1>

            <?php if (empty($_SESSION['cart'])) { ?>
                <div class="alert alert-info">
                    <p>Your cart is empty.</p>
                    <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php } else { ?>
                <form method="post" action="">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cart_total = 0;
                            foreach ($_SESSION['cart'] as $product_id => $item) {
                                $subtotal = $item['price'] * $item['quantity'];
                                $cart_total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $product_id; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control">
                                    </td>
                                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                                    <td>
                                        <a href="cart.php?remove=<?php echo $product_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                            Remove
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Cart Total:</th>
                                <th>$<?php echo number_format($cart_total, 2); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                    <button type="submit" name="update_cart" class="btn btn-info">Update Cart</button>
                    <a href="cart.php?clear=1" class="btn btn-warning" onclick="return confirm('Clear cart?');">Clear Cart</a>
                    <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
                </form>

                <hr>
                <form action="checkout.php" method="POST">
                    <div class="well">
                        <h4>Proceed to Checkout</h4>
                        <button type="submit" class="btn btn-lg btn-success">
                            Checkout
                        </button>
                    </div>
                </form>
            <?php } ?>
        </div>

        <?php include "includes/sidebar.php"; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>
