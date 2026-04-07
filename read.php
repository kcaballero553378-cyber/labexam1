<?php
include 'db.php';

$sql = "SELECT * FROM employee";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5' cellspacing='0'>
    <tr>
        <th>Name</th>
        <th>Position</th>
        <th>SalaryPerDay</th>
        <th>Days</th>
        <th>Salary</th>
        <th>Actions</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        $salary = $row['salaryperday'] * $row['date'];
        echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['position']."</td>
        <td>".$row['salaryperday']."</td>
        <td>".$row['date']."</td>
        <td>".$salary."</td>
        <td>
            <a href='update.php?name=".$row['name']."'>Edit</a> | 
            <a href='delete.php?name=".$row['name']."'>Delete</a>
        </td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "No employees found.";
}
?>
<br>
<a href="create.php">Add New Employee</a>