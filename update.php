<?php
include 'db.php';

// 1️⃣ Load employee data
if (isset($_GET['name'])) {
    $original_name = $_GET['name'];

    $result = $conn->query("SELECT * FROM employee WHERE name = '$original_name' LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $employee = $result->fetch_assoc();
    } else {
        echo "No employee found.";
        exit();
    }
} else {
    echo "No employee selected.";
    exit();
}

// 2️⃣ Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original_name = $_POST['original_name']; // hidden input
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salaryperday = $_POST['salaryperday'];
    $date = $_POST['date'];
    $salary = $salaryperday * $date;

    $sql = "UPDATE employee 
            SET name='$name',
                position='$position',
                salaryperday='$salaryperday',
                date='$date',
                salary='$salary'
            WHERE name='$original_name' 
            LIMIT 1"; // only update the first matching row

    if ($conn->query($sql) === TRUE) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Update Employee</h2>
<form method="POST">
    <!-- hidden field stores the original name -->
    <input type="hidden" name="original_name" value="<?php echo $employee['name']; ?>">

    Name:<br>
    <input type="text" name="name" value="<?php echo $employee['name']; ?>" required><br><br>

    Position:<br>
    <input type="text" name="position" value="<?php echo $employee['position']; ?>" required><br><br>

    Salary per day:<br>
    <input type="number" name="salaryperday" value="<?php echo $employee['salaryperday']; ?>" required><br><br>

    Days:<br>
    <input type="number" name="date" value="<?php echo $employee['date']; ?>" required><br><br>

    <input type="submit" value="Update Employee">
</form>