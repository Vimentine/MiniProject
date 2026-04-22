<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_id'])){
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.course_id, c.course_name, c.course_code, c.credit
        FROM courses c
        INNER JOIN registrations r ON c.course_id = r.course_id
        WHERE r.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$courses = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Registered Courses</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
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
            margin-left: 10px;
        }

        .container{
            padding: 30px;
        }

        table{
            width: 60%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            margin: 0 auto;
        }

        th{
            background: #6c63ff;
            color: white;
            padding: 12px;
        }

        td{
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover{
            background: #f2f2ff;
        }

        .empty{
            text-align:center;
            margin-top:20px;
            color:red;
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>PCRS</h2>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<div class="container">

<table>
    <tr>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>Course Code</th>
        <th>Credit</th>
    </tr>

    <?php if($courses->num_rows > 0): ?>
        <?php while($row = $courses->fetch_assoc()): ?>
        <tr>
            <td><?= $row['course_id'] ?></td>
            <td><?= $row['course_name'] ?></td>
            <td><?= $row['course_code'] ?></td>
            <td><?= $row['credit'] ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="empty">No courses registered yet</td>
        </tr>
    <?php endif; ?>

</table>

</div>

</body>
</html>