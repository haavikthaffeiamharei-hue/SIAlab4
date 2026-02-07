<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";
require_once __DIR__ . '/admin/includes/ecommerce/Order.php';
require_once __DIR__ . '/admin/includes/ecommerce/OrderItem.php';

// PHPMailer for Mailtrap
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

// Check if cart exists
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty. <a href='shop.php'>Go back to shop</a></p>";
    include "includes/footer.php";
    exit;
}

$cart = $_SESSION['cart'];
$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Handle checkout submission
if (isset($_POST['checkout'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            // NULL user_id for guest checkout (no user account)
            $guest_user_id = NULL;

            // Create order and get the order ID
            $order = new Order($connection);
            $order_id = $order->create($guest_user_id, $total_amount, 'pending', $name, $email, $phone); // returns real order_id

            // Create order items
            foreach ($cart as $item) {
                $orderItem = new OrderItem($connection);
                $orderItem->create($order_id, $item['product_id'], $item['quantity'], $item['price']);
            }

            // Send confirmation email using Mailtrap
            $mail = new PHPMailer(true);
            try {
                // Mailtrap SMTP settings
                $mail->isSMTP();
                $mail->Host = 'smtp.mailtrap.io';           // Mailtrap host
                $mail->Port = 2525;                          // Mailtrap port
                $mail->SMTPAuth = true;
                $mail->Username = '5d498107ae9721';  // Replace with your Mailtrap username
                $mail->Password = '12504545d50e06';  // Replace with your Mailtrap password
                $mail->SMTPSecure = 'tls';

                // Email details
                $mail->setFrom('noreply@yourshop.com', 'Your Shop');
                $mail->addAddress($email, $name);
                $mail->Subject = "Order Confirmation - Order #$order_id";

                // Email body
                $messageBody = "Hello $name,\n\nThank you for your order!\nOrder ID: $order_id\nTotal: $" 
                               . number_format($total_amount, 2) . "\n\nItems:\n";
                foreach ($cart as $item) {
                    $messageBody .= "- {$item['name']} x {$item['quantity']} = $" 
                                . number_format($item['price'] * $item['quantity'], 2) . "\n";
                }
                $messageBody .= "\nWe will contact you shortly.\n\nThank you!";

                $mail->Body = $messageBody;
                $mail->isHTML(false);

                $mail->send();
            } catch (Exception $e) {
                // Log email error but don't fail the order
                error_log("Email send error: " . $mail->ErrorInfo);
            }

            // Clear cart
            unset($_SESSION['cart']);

            // Redirect to thank you page
            header("Location: thankyou.php?order_id=$order_id");
            exit;

        } catch (Exception $e) {
            $error = "Order creation failed: " . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <h1>Checkout</h1>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post" action="">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" class="form-control" required>
        </div>
        <button type="submit" name="checkout" class="btn btn-success">Place Order</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
