<?php
$connection = new mysqli("localhost", "root", "", "registration");

if ($connection->connect_error) {
  die("Connection failed: " . $connection->connect_error);
} else {
  echo "✅ Database connected successfully!";
}
?>
