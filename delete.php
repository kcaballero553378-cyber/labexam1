<?php

include 'db.php';

if (isset($_GET['name'])) {
  $name = $_GET['name'];
  $sql = "DELETE FROM employee WHERE name = $name";



  if ($conn->query($sql) === TRUE) {

    echo "Record deleted successfully";

  } else {

    echo "Error: " . $sql . "<br>" . $conn->error;

  }

}

?>

