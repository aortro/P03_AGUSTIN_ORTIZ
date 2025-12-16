<?php
include 'config.php';

// Create connection (procedural)
$conn = mysqli_connect($servername, $username, $password, $dbname);


// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";


// Prepare statement
$stmt = mysqli_prepare($conn,
    "INSERT INTO MyGuests (firstname, lastname, email, phone, user_code)
     VALUES (?, ?, ?, ?, ?)"
);


// Bind parameters (5 strings: sssss)
mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $email, $phone, $user_code);


// --------- FIRST RECORD ---------
$firstname = "John";
$lastname  = "Doe";
$email     = "john@example.com";
$phone     = "555111111";
$user_code = "u00001";
mysqli_stmt_execute($stmt);


// --------- SECOND RECORD ---------
$firstname = "Mary";
$lastname  = "Moe";
$email     = "mary@example.com";
$phone     = "555222222";
$user_code = "u00002";
mysqli_stmt_execute($stmt);


// --------- THIRD RECORD ---------
$firstname = "Julie";
$lastname  = "Dooley";
$email     = "julie@example.com";
$phone     = "555333333";
$user_code = "u00003";
mysqli_stmt_execute($stmt);


echo "New records created successfully";


// Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>