<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body{
            margin: 0;
            font-family: Arial, sans-serif;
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

        .navbar h2{
            margin: 0;
            font-size: 20px;
        }

        .logout-btn{
            background: white;
            color: #6c63ff;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover{
            background: #e0e0ff;
        }

        .container{
            padding: 30px;
        }

        h1{
            color: #333;
            text-align:center;
        }

        .card-container{
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px;
            text-align:center;
        }

        .card{
    background: white;
    width: 220px;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
    text-align: center;
}

.card:hover{
    transform: translateY(-5px);
}
        

        .card a{
            display: block;
            margin-top: 15px;
            padding: 10px;
            background: #6c63ff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .card a:hover{
            background: #574fd6;
        }

        .admin-box{
            background: #fff3cd;
            padding: 10px;
            border-radius: 8px;
            display: inline-block;
        }
    </style>
</head>

<body>
<div class="navbar">
    <h2>PCRS</h2>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

<div class="container">

<?php if($role == 'admin'){ ?>

    <h3 style="text-align:center"> Admin Dashboard</h3>
    <div class="admin-box"></div>

    <div class="card-container">
        <div class="card">
            <h4>Manage Courses</h4>
            <a href="admin_courses.php">Open</a>
        </div>
    </div>

<?php } else { ?>

    <h1 style="text-align:center">Student Dashboard</h1>

    <div class="card-container">

        <div class="card" >
            <h4>Register Courses</h4>
            <a href="register_course.php">Open</a>
        </div>

        <div class="card">
            <h4>View Courses</h4>
            <a href="courses.php">Open</a>
        </div>
    </div>
<?php } ?>
</div>
</body>
</html>