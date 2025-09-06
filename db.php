<?php

$username = "root";
$host = "localhost";
$pass = "";

$conn = new mysqli($host , $username , $pass);

if ($conn-> connect_error) {
    echo "Connection error";
}
else{
    echo "DB Connected";
}