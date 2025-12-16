<?php
include 'config.php';


// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";


// Lanzamos la consulta con los nuevos campos
$sql = "SELECT id, firstname, lastname, email, phone, user_code
  FROM MyGuests
  ORDER BY lastname";

$result = mysqli_query($conn, $sql);


if ($result == false) {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
elseif (mysqli_num_rows($result) > 0) {


  // Convertir todo a un array asociativo
  $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);


  // Recorrer con foreach y mostrar todos los campos
  foreach ($rows as $row) {
    echo "id: " . $row["id"] .
         " - Name: " . $row["firstname"] . " " . $row["lastname"] .
         " - Email: " . $row["email"] .
         " - Phone: " . $row["phone"] .
         " - Code: " . $row["user_code"] . "<br>";
  }


} else {
  echo "0 results";
}


// Close connection
mysqli_close($conn);
?>