<?php
class OrderItem {
    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
    }

    public function create($order_id, $product_id, $quantity, $price) {
        $stmt = $this->connection->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            die("Prepare failed: " . $this->connection->error);
        }

        $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);

        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        $stmt->close();
        return true;
    }
}
?>
