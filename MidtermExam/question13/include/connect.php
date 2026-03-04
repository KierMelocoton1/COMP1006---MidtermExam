<?php
$host = "localhost";
$dbname = "examdb";
$username = "username";
$password = "";

try{
    $conn = new PDO(“mysql:host=$host;dbname=$dbname”, $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo “Connection successful”;
}

catch (PDOException $e) {
echo “Connection has failed: “ . $e->getMessage();
}

?>