<?php

require_once "db.php";


$create_db = "CREATE DATABASE IF NOT EXISTS student_info";

if ($conn->query($create_db)) {
    echo "<br>DATABASE CREATED <br>";
}
else{
    echo "ERROR CREATING DATABASE";
}

$usedb = "USE student_info";

$conn->query($usedb);

$tables = "CREATE TABLE IF NOT EXISTS student_data (
id INT AUTO_INCREMENT PRIMARY KEY,
student_name VARCHAR(255) NOT NULL,
student_email VARCHAR(255) NOT NULL,
student_pass CHAR(60) NOT NULL,
student_roll_num INT NOT NULL UNIQUE,
student_phone_num VARCHAR(20) NOT NULL,
student_subject VARCHAR(255) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )
";

if ($conn->query($tables) === TRUE) {
    echo "<br> TABLE CREATED";
}
else{
    echo "<br> ERROR" . $conn->error;
}