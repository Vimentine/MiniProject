<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

// get all courses
$courses = $conn->query("SELECT * FROM courses");

// get registered courses for this user
$registered = $conn->prepare("SELECT course_id FROM registrations WHERE user_id=?");
$registered->bind_param("i", $user_id);
$registered->execute();
$result = $registered->get_result();

$myCourses = [];
while($row = $result->fetch_assoc()){
    $myCourses[] = $row['course_id'];
}
?>

<h2>Course List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>Action</th>
    </tr>

<?php while($row = $courses->fetch_assoc()): ?>
    <tr>
        <td><?= $row['course_id'] ?></td>
        <td><?= $row['course_name'] ?></td>
        <td>

            <?php if(in_array($row['course_id'], $myCourses)): ?>

                <a href="drop.php?course_id=<?= $row['course_id'] ?>"
                   onclick="return confirm('Drop this course?')">
                   Drop
                </a>

            <?php else: ?>

                <a href="register.php?course_id=<?= $row['course_id'] ?>">
                   Register
                </a>

            <?php endif; ?>

        </td>
    </tr>
<?php endwhile; ?>

</table>