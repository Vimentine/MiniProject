<?php
include 'config.php';
session_start();

if($_SESSION['role'] != 'admin'){
    die("Access denied");
}

if(!isset($_GET['course_id'])){
    die("Invalid request");
}

$course_id = $_GET['course_id'];

$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id=?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    die("Course not found");
}

if(isset($_POST['update'])){
    $name = $_POST['course_name'];
    $code = $_POST['course_code'];
    $credit = $_POST['credit'];

    if(empty($name) || empty($code) || empty($credit)){
        echo "<script>alert('All fields required');</script>";
    } else {

        $stmt = $conn->prepare("UPDATE courses 
                                SET course_name=?, course_code=?, credit=? 
                                WHERE course_id=?");

        $stmt->bind_param("ssii", $name, $code, $credit, $course_id);

        if($stmt->execute()){
            header("Location: admin_courses.php");
            exit();
        } else {
            echo "<script>alert('Error updating');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>

    <style>
        body{
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }
        .navbar{
            background: #6c63ff;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a{
            background: white;
            color: #6c63ff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover{
            background: #e0e0ff;
        }

        h2{
            text-align: center;
            margin-top: 20px;
        }

        .form-box{
            width: 350px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus{
            border-color: #6c63ff;
        }

        button{
            width: 100%;
            padding: 10px;
            background: #6c63ff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover{
            background: #574fd6;
        }

        .back{
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #6c63ff;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>PCRS</h2>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<h2>Update Course Details</h2>

<div class="form-box">

<form method="POST">

    Course Name:
    <input type="text" name="course_name" value="<?= $row['course_name']; ?>" required>

    Course Code:
    <input type="text" name="course_code" value="<?= $row['course_code']; ?>" required>

    Credit:
    <input type="number" name="credit" value="<?= $row['credit']; ?>" required>

    <button type="submit" name="update">Update</button>

</form>

</div>

</body>
</html>