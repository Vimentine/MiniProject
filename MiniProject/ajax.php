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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

.navbar{
    background:#6c63ff;
    color:white;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
}

.navbar a{
    background:white;
    color:#6c63ff;
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
}

.container{
    padding:30px;
    text-align:center;
}

table{
    width:80%;
    margin:auto;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th{
    background:#6c63ff;
    color:white;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

tr:hover{
    background:#f2f2ff;
}

.add-btn{
    display:inline-block;
    margin-bottom:15px;
    background:#6c63ff;
    color:white;
    padding:10px 15px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
}

.edit{
    color:#2980b9;
    font-weight:bold;
}

.delete-btn{
    color:red;
    font-weight:bold;
    cursor:pointer;
}

#msg{
    margin-bottom:15px;
    color:green;
    font-weight:bold;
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

<div id="msg"></div>

<table>
<tr>
    <th>ID</th>
    <th>Course Name</th>
    <th>Course Code</th>
    <th>Credit</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr id="row_<?php echo $row['course_id']; ?>">
    <td><?php echo $row['course_id']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['course_code']; ?></td>
    <td><?php echo $row['credit']; ?></td>
    <td>
        <a class="edit" href="edit_course.php?course_id=<?php echo $row['course_id']; ?>">Edit</a> |
        <span class="delete-btn" data-id="<?php echo $row['course_id']; ?>">Delete</span>
    </td>
</tr>
<?php } ?>

</table>

</div>

<script>
$(document).ready(function(){

    $(".delete-btn").click(function(){

        let id = $(this).data("id");

        if(confirm("Are you sure want to delete this course?")){

            $.ajax({
                url:"delete_course_ajax.php",
                type:"POST",
                data:{course_id:id},

                success:function(response){

                    if(response=="success"){
                        $("#row_"+id).fadeOut();
                        $("#msg").html("Course deleted successfully.");
                    }else{
                        $("#msg").html("Delete failed.");
                    }

                }

            });

        }

    });

});
</script>

</body>
</html>