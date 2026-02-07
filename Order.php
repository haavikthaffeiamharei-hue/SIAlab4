<?php
class Order {
    private $connection;
    private $order_id;

    public function __construct($connection) {
        $this->connection = $connection;
    }

   public function create($user_id, $total_amount) {
    if ($user_id === null) {
        $user_id = 0; // dummy guest user
    }

    $stmt = $this->connection->prepare(
        "INSERT INTO orders (user_id, total_amount) VALUES (?, ?)"
    );

    if (!$stmt) {
        throw new Exception("Prepare failed: " . $this->connection->error);
    }

    $stmt->bind_param("id", $user_id, (float)$total_amount);

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $this->order_id = $stmt->insert_id;
    $stmt->close();

    return $this->order_id; // return the actual ID
}

}
?>
