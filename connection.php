<!-- <?php
$dbconn = mysqli_connect("localhost","root","","dairyproducts");

// Check connection
if (!$dbconn)
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  } 
?> -->
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dairyproducts"; // Make sure this matches your phpMyAdmin database name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
