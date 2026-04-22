<?php
include 'config.php';

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password_plain = $_POST['password'];
    $role = $_POST['role'];

    // ================= PASSWORD VALIDATION =================
    $uppercase = preg_match('@[A-Z]@', $password_plain);
    $special   = preg_match('@[^\w]@', $password_plain);

    if(strlen($password_plain) < 8){
        echo "<script>alert('Password must be at least 8 characters');</script>";
    }
    else if(!$uppercase){
        echo "<script>alert('Password must contain at least 1 uppercase letter');</script>";
    }
    else if(!$special){
        echo "<script>alert('Password must contain at least 1 special character');</script>";
    }
    else{

        $password = password_hash($password_plain, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $password, $role);

        if($stmt->execute()){
            echo "<script>alert('Registration successful');</script>";
        } else {
            echo "<script>alert('Error');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container{
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 320px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        input, select{
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        input:focus, select:focus{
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
            margin-top: 10px;
            font-weight: bold;
        }

        button:hover{
            background: #574fd6;
        }

        .login-link{
            text-align: center;
            margin-top: 15px;
        }

        .login-link a{
            color: #6c63ff;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover{
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>User Register</h2>

    <form method="POST">

        Username:
        <input type="text" name="username" required>

        Password:
        <input type="password" name="password" required
               placeholder="Min 8 chars, 1 uppercase, 1 special character">

        Role:
        <select name="role">
            <option value="student">Student</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>