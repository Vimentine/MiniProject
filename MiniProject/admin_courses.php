<?php 
include 'config.php';
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Courses</title>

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
            margin-left: 8px;
        }

        .container{
            padding: 30px;
            text-align: center;
        }

        table{
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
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

        .edit{
            color: #2980b9;
            font-weight: bold;
        }

        .delete{
            color: red;
            font-weight: bold;
        }

        a{
            text-decoration: none;
        }

        .add-btn{
            display:inline-block;
            margin-bottom:15px;
            background:#6c63ff;
            color:white;
            padding:10px 16px;
            border-radius:6px;
            font-weight:bold;
        }

        .add-btn:hover{
            background:#574fd6;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>PCRS</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <a href="add_course.php" class="add-btn">+ Add Course</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Course Code</th>
            <th>Credit</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['course_id']; ?></td>
            <td><?php echo $row['course_name']; ?></td>
            <td><?php echo $row['course_code']; ?></td>
            <td><?php echo $row['credit']; ?></td>
            <td>
                <a class="edit" href="edit_course.php?course_id=<?php echo $row['course_id']; ?>">Edit</a> |
                
                <a class="delete" 
                   href="delete_course.php?course_id=<?php echo $row['course_id']; ?>"
                   onclick="return confirm('Are you sure want to delete this course?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>