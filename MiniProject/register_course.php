<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_id'])){
    die("Please login first");
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['register_course'])){
    $course_id = $_POST['course_id'];

    $check = $conn->prepare("SELECT * FROM registrations WHERE user_id=? AND course_id=?");
    $check->bind_param("ii", $user_id, $course_id);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows == 0){
        $stmt = $conn->prepare("INSERT INTO registrations(user_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $course_id);
        $stmt->execute();
    }

    header("Location: register_course.php");
    exit;
}

if(isset($_GET['drop'])){
    $course_id = $_GET['drop'];

    $stmt = $conn->prepare("DELETE FROM registrations WHERE user_id=? AND course_id=?");
    $stmt->bind_param("ii", $user_id, $course_id);
    $stmt->execute();

    header("Location: register_course.php");
    exit;
}

$courses = $conn->query("SELECT * FROM courses");

$stmt = $conn->prepare("SELECT course_id FROM registrations WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$registered = [];
while($row = $res->fetch_assoc()){
    $registered[] = $row['course_id'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Registration</title>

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
            text-align: left;
        }

        td{
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover{
            background: #f2f2ff;
        }

        .btn{
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .register{
            background: #6c63ff;
            color: white;
        }

        .register:hover{
            background: #574fd6;
        }

        .drop{
            background: #ff4d4d;
            color: white;
        }

        .drop:hover{
            background: #d63031;
        }

        .status{
            font-weight: bold;
        }

        .yes{
            color: green;
        }

        .no{
            color: red;
        }

        form{
            display: inline;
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
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = $courses->fetch_assoc()): ?>

    <tr>
        <td><?= $row['course_id'] ?></td>
        <td><?= $row['course_name'] ?></td>

        <td class="status">
            <?php if(in_array($row['course_id'], $registered)): ?>
                <span class="yes">Registered</span>
            <?php else: ?>
                <span class="no">Not Registered</span>
            <?php endif; ?>
        </td>

        <td>

            <?php if(in_array($row['course_id'], $registered)): ?>
                <a class="btn drop"
                   href="?drop=<?= $row['course_id'] ?>"
                   onclick="return confirm('Drop this course?')">
                   Drop
                </a>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
                    <button class="btn register" type="submit" name="register_course">
                        Register
                    </button>
                </form>
            <?php endif; ?>

        </td>
    </tr>

    <?php endwhile; ?>
</table>
</div>
</body>
</html>