<?php

require_once "config.php";

session_start();

if (isset($_POST['submit'])) {

    $user_input = $_POST['student_name'];
    $student_pass = $_POST['student_pass'];
    
    $login_query = "SELECT * FROM student_data WHERE student_name = ? OR student_email = ? LIMIT 1";

    $stat = $conn->prepare($login_query);
    $stat->bind_param("ss" , $user_input , $user_input);
    $stat->execute();

    $res = $stat->get_result();

    if ($res->num_rows > 0) {
        $rows = $res->fetch_assoc();

        $stored_hash = $rows['student_pass'];

        if (password_verify($student_pass , $stored_hash)) {
            
            $_SESSION['student_id'] = $rows['id'];
            $_SESSION['student_name'] = $rows['student_name'];

            echo "Login successful. Welcome" . $rows['student_name'];

            header("location: dashboard.php");
            exit;
        }
        else{
            echo "Wrong password";
        }
    }
    else {
        echo "❌ No account found with that username/email";
    }
}




?>

<h1>Login Here</h1>

<form method="post">
    <label for="Student Name">
        Student Name or Email
    </label>
    <input type="text" name="student_name" id="">
    <br><br>
    <label for="Student Password">
        Student Password
    </label>
    <input type="password" name="student_pass" id="">
    <br><br>
    <input type="submit" value="submit" name="submit">

</form>

<h4>
    Don't have an account? <a href="register.php">Register Here</a>
</h4>

<style>
    form label{ 
        display: inline-block;
        width: 160px; /* adjust width as needed */
  
    }
</style>