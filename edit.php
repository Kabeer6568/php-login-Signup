<?php

require_once "config.php";

session_start();

if (!isset($_SESSION['student_id'])) {
    header("location: login.php");
    exit;
}

if (isset($_GET['id']) && (int)$_SESSION['student_id'] === 1) {
    $id = (int)$_GET['id']; // admin can edit anyone
} else {
    $id = (int)$_SESSION['student_id']; // normal student can only edit themselves
}

$get_data = "SELECT * FROM student_data WHERE id = ? ";
$stat = $conn->prepare($get_data);
$stat->bind_param("i" , $id);
$stat->execute();

$res = $stat->get_result()->fetch_assoc();

if (isset($_POST['update'])) {
    $student_name = $_POST['student_name'];
    $student_email = $_POST['student_email'];
    $student_pass = $_POST['student_pass'];
    $student_roll_num = $_POST['student_roll_num'];
    $student_phone_num = $_POST['student_phone_num'];
    $student_subject = $_POST['student_subject'];

    if (!empty($student_pass)) {
        $hash_pass = password_hash($student_pass , PASSWORD_BCRYPT);
    }
    else{
        $hash_pass = $res['student_pass'];
    }

    

    $update_query = "UPDATE student_data SET student_name = ? , student_email = ? , student_pass = ? , 
    student_roll_num = ? , student_phone_num = ? , student_subject = ? WHERE id = ?";

    $update_stat = $conn->prepare($update_query);
    $update_stat->bind_param("sssiisi" , $student_name , $student_email , $hash_pass , $student_roll_num , 
    $student_phone_num , $student_subject , $id);

    if ($update_stat->execute()) {
        echo "Data Updated";
        header("location: dashboard.php");
        exit;
    }
    else{
        echo "There was an error";
    }



}

?>


<h1>Edit Here</h1>

<form method="post">
    <label for="Student Name">
        Student Name
    </label>
    <input type="text" name="student_name" value="<?php echo $res['student_name'] ?>">
    <br><br>
    <label for="Student Email">
        Student Email
    </label>
    <input type="email" name="student_email" value="<?php echo $res['student_email'] ?>">
    <br><br>
    <label for="Student Password">
        Student Password
    </label>
    <input type="password" name="student_pass" >
    <br><br>
    <label for="Student Roll Number">
        Student Roll Number
    </label>
    <input type="text" name="student_roll_num" value="<?php echo $res['student_roll_num'] ?>">
    <br><br>
    <label for="Student Phone Number">
        Student Phone Number
    </label>
    <input type="text" name="student_phone_num" value="<?php echo $res['student_phone_num'] ?>">
    <br><br>
    <label for="Student Subject">
        Student Subject
    </label>
    <input type="text" name="student_subject" value="<?php echo $res['student_subject'] ?>">
    <br><br>
    <input type="submit" value="submit" name="update">

</form>

<h4>
    Go back? <a href="dashboard.php">Dashboard</a>
</h4>

<style>
    form label{ 
        display: inline-block;
        width: 160px; /* adjust width as needed */
  
    }
</style>