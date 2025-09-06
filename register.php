<?php

require_once 'config.php';

if (isset($_POST['submit'])) {
    $student_name = $_POST['student_name'];
    $student_email = $_POST['student_email'];
    $student_pass = $_POST['student_pass'];
    $student_roll_num = $_POST['student_roll_num'];
    $student_phone_num = $_POST['student_phone_num'];
    $student_subject = $_POST['student_subject'];

    $hash_pass = password_hash($student_pass, PASSWORD_BCRYPT);

    $reg_sql = "INSERT INTO student_data (student_name , student_email , student_pass , student_roll_num ,
     student_phone_num , student_subject) VALUES (? , ? , ? , ? , ? , ?)";
    $stat = $conn->prepare($reg_sql);
    $stat->bind_param("sssiis" , $student_name , $student_email , $hash_pass , $student_roll_num , 
    $student_phone_num , $student_subject);

    $valid_query = "SELECT * FROM student_data WHERE student_roll_num = '$student_roll_num'";
    $res = $conn->query($valid_query);

    if ($res->num_rows > 0) {
        echo "<br><br>Roll Number Already Exists";
    }elseif ($stat->execute()) {
        echo "<br><br>Regisstration Complete";
    }
    else{
        echo "There was an error";
    }

    $stat->close();

    

}



?>

<h1>Register Here</h1>

<form method="post">
    <label for="Student Name">
        Student Name
    </label>
    <input type="text" name="student_name" id="">
    <br><br>
    <label for="Student Email">
        Student Email
    </label>
    <input type="email" name="student_email" id="">
    <br><br>
    <label for="Student Password">
        Student Password
    </label>
    <input type="password" name="student_pass" id="">
    <br><br>
    <label for="Student Roll Number">
        Student Roll Number
    </label>
    <input type="text" name="student_roll_num" id="">
    <br><br>
    <label for="Student Phone Number">
        Student Phone Number
    </label>
    <input type="text" name="student_phone_num" id="">
    <br><br>
    <label for="Student Subject">
        Student Subject
    </label>
    <input type="text" name="student_subject" id="">
    <br><br>
    <input type="submit" value="submit" name="submit">

</form>

<h4>
    Already have an account? <a href="login.php">Login Here</a>
</h4>

<style>
    form label{ 
        display: inline-block;
        width: 160px; /* adjust width as needed */
  
    }
</style>