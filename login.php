<?php
// Show errors (helpful for beginners)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connect to MySQL database
$conn = new mysqli("localhost", "root", "", "registration");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Check empty fields
  if (empty($email) || empty($password)) {
    echo "<p style='color:red;'>Please fill in both fields!</p>";
  } else {
    // Check user credentials
    $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      echo "<p style='color:green;'>Login successful! Welcome back.</p>";
    } else {
      echo "<p style='color:red;'>Invalid email or password!</p>";
    }
  }
}

$conn->close();
?>
