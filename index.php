<?php

require_once "config.php";

session_start();

if (!isset($_SESSION['student_id'])) {
    header("location: login.php");
    exit;
}
$student_id = $_SESSION['student_id'];

if ($student_id === 1) {
    $admin_query = "SELECT * FROM student_data";
    $res = $conn->query($admin_query);
    

    
    

// $stat  = $conn->prepare($admin_query);
// $stat->bind_param('i' , $student_id);
// $stat->execute();
// $res = $stat->get_result();
// $student_profile = $res->fetch_assoc();



?>

<h1>
    STUDENT PROFILE 
</h1>
<br><br>




<table>
    <tr>
        <th>Student Name</th>
        <th>Student Email</th>
        <th>Student Roll Number</th>
        <th>Student Phone Number</th>
        <th>Student Subject</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>
    <?php 
        while ($row = $res->fetch_assoc()) {
        ?>
    <tr>
        
        <td><?php echo htmlspecialchars($row['student_name']) ?></td>
        <td><?php echo htmlspecialchars($row['student_email']) ?></td>
        <td><?php echo htmlspecialchars($row['student_roll_num']) ?></td>
        <td><?php echo htmlspecialchars($row['student_phone_num']) ?></td>
        <td><?php echo htmlspecialchars($row['student_subject']) ?></td>
        <td><a href="edit.php?id=<?php echo $row['id'] ?>">Edit Profile</a></td>
        <td><a href="delete.php?id=<?php echo $row['id'] ?>">Delete Profile</a></td>
    </tr>
    <?php } ?>
</table>

<style>
    table th{
        border: 1px solid;
        border-radius: 2px;
        padding: 5px;
        margin: 5px
    }
    table td{
        border: 1px solid;
        border-radius: 2px;
        padding: 5px;
        margin: 5px
    }
</style>


<?php
}
else{
    echo "<br><br>ACCESS DENIED!
    <br>
    <h4>
    Go back? <a href='dashboard.php'>Go Back</a>
</h4>";
}
