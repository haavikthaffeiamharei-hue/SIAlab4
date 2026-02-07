<?php
$db["db_host"] = "localhost";
$db["db_user"] = "root";
$db["db_pass"] = "";
$db["db_name"] = "local_cms";

foreach ($db as $key => $value) {
    define(strtoupper($key), $value);
}

// Object-oriented MySQLi connection
$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>
