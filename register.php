<?php
// Connect to MySQL database
$conn = new mysqli("localhost", "root", "", "registration");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data from POST
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];

// Validate fields
if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
  die("All fields are required!");
}

if ($password !== $confirm) {
  die("Passwords do not match!");
}

// Insert data into user table
$sql = "INSERT INTO user (email, name, password) VALUES ('$email', '$name', '$password')";

if ($conn->query($sql) === TRUE) {
  echo "Registration successful! <a href='login.html'>Go to Login</a>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
