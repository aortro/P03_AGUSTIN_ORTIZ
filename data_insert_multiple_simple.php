 <?php
include 'config.php';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Prepare the multiple query
$sql  = "INSERT INTO MyGuests (firstname, lastname, email, phone, user_code)
VALUES ('John', 'Doe', 'john@example.com', '555111111', 'u00001');";

$sql .= "INSERT INTO MyGuests (firstname, lastname, email, phone, user_code)
VALUES ('Mary', 'Moe', 'mary@example.com', '555222222', 'u00002');";

$sql .= "INSERT INTO MyGuests (firstname, lastname, email, phone, user_code)
VALUES ('Julie', 'Dooley', 'julie@example.com', '555333333', 'u00003');";


if (mysqli_multi_query($conn, $sql)) {
  echo "New records created successfully";
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Close connection
mysqli_close($conn);
?> 
