<?php

//database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "library_membership";

//create the database connection
$conn = new mysqli($host, $username, $password, $database);

//check whether the connection made was successful
if($conn->connect_error){
    die("Database connection failed:" . $conn->connect_error);
}

//set the character encoding
$conn->set_charset("utf8mb4");
?>