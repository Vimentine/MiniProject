<?php
$conn = new mysqli("localhost","root","","pcrs");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>