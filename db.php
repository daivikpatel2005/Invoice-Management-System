<?php
// db.php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'udc_new';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}else{
    // echo "✅";
}

?>
