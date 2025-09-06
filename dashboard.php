<?php

require_once "config.php";

session_start();

if (!isset($_SESSION['student_id'])) {
    header("location: login.php");
    exit;
}
$student_id = $_SESSION['student_id'];

$prof_query = "SELECT student_name , student_email , student_roll_num , student_phone_num , 
student_subject FROM student_data WHERE id = ?";
$stat  = $conn->prepare($prof_query);
$stat->bind_param('i' , $student_id);
$stat->execute();
$res = $stat->get_result();
$student_profile = $res->fetch_assoc();



?>

<h1>
    STUDENT PROFILE 
</h1>
<br><br>
Student Name : <?php echo htmlspecialchars($student_profile['student_name']); ?>
<br><br>
Student Email : <?php echo htmlspecialchars($student_profile['student_email']); ?>

<br><br>
Student Roll Number : <?php echo htmlspecialchars($student_profile['student_roll_num']); ?>
<br><br>
Student Phone Number : <?php echo htmlspecialchars($student_profile['student_phone_num']); ?>
<br><br>
Student Subject : <?php echo htmlspecialchars($student_profile['student_subject']); ?>
<br><br>

<a href="edit.php?id=<?php echo $student_id ?>">Edit Profile</a>