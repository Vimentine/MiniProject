<?php
include 'config.php';
session_start();

if(isset($_POST['add'])){

    $course_name = $_POST['course_name'];
    $course_code = $_POST['course_code'];
    $credit = $_POST['credit'];

    $stmt = $conn->prepare("INSERT INTO courses(course_name, course_code, credit) VALUES (?,?,?)");
    $stmt->bind_param("ssi", $course_name, $course_code, $credit);
    $stmt->execute();

    echo "<script>alert('Course added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>

    <style>
        body{
            font-family: Arial;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container{
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        input{
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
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
            margin-top: 10px;
        }

        button:hover{
            background: #574fd6;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:15px;
            color:#6c63ff;
            font-weight:bold;
            text-decoration:none;
        }

        .back:hover{
            text-decoration:underline;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Add Course</h2>

    <form method="POST">
        <input type="text" name="course_name" placeholder="Enter course name" required>
        <input type="text" name="course_code" placeholder="Enter course code" required>
        <input type="number" name="credit" placeholder="Enter course credit" required>

        <button type="submit" name="add">Add Course</button>
    </form>

    <!-- BACK LINK -->
    <a class="back" href="admin_courses.php">← Back to Courses</a>

</div>

</body>
</html>