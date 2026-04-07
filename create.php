<?php
include 'db.php';
 
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $position = $_POST['position'];
  $salaryperday = $_POST['salaryperday'];
  $date = $_POST['date'];
  
 
 $salary = $salaryperday * $date;
 
  $sql = "INSERT INTO employee (name, position, salaryperday, date, salary) VALUES ('$name', '$position', '$salaryperday', '$date', '$salary')";
 
 
 
  if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    header("Location: read.php");
 
 
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
 
 
?>
<form method="POST">
  Name: <input type="text" name="name" required><br>
  Position: <input type="text" name="position" required><br>
  SalaryPerDay: <input type="number" name="salaryperday" required><br>
  Date: <input type="number" name="date"required><br>
  
 
  <input type="submit" value="Submit" > 
 
 
</form>