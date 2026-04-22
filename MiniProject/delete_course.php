<?php
include 'config.php';
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    die("Access denied");
}

if(!isset($_GET['course_id'])){
    die("No course selected");
}

$course_id = $_GET['course_id'];

$stmt = $conn->prepare("DELETE FROM courses WHERE course_id=?");
$stmt->bind_param("i", $course_id);

if($stmt->execute()){
    header("Location: admin_courses.php");
    exit();
} else {
    echo "Delete failed: " . $stmt->error;
}
?>