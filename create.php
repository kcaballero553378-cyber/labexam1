<?php

include 'db.php';



if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_POST['name'];
  $position = $_POST['position'];
  $salaryperday = $_POST['salaryperday'];
  $date = $_POST['date'];


  $salary = $salaryperday * $date;
  $sql = "INSERT INTO employee (name, position, salaryperday, date) VALUES ('$name', '$position', '$salaryperday', '$date')";



  if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    header("location: read.php");
    exit();
  } else {

    echo "Error: " . $sql . "<br>" . $conn->error;

  }

}

?>



<!DOCTYPE html>
<html>
<head>
  <title>Create Employee</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 350px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: #6c63ff;
      box-shadow: 0 0 5px rgba(108,99,255,0.5);
    }

    button {
      width: 100%;
      padding: 12px;
      background: #6c63ff;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #574fd6;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Add Employee</h2>

  <form method="POST">
    <input type="text" name="name" placeholder="Enter name" required>
    <input type="text" name="position" placeholder="Enter position" required>
    <input type="number" name="salaryperday" placeholder="Salary per day" required>
    <input type="number" name="date" placeholder="Number of days" required>
    <button type="submit">Submit</button>
  </form>
</div>

</body>
</html>