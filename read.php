<?php
include 'db.php';
 
 
$sql = "SELECT name, position, salaryperday, date, salary FROM employee";
$result = $conn->query($sql);
 
 
 
if ($result->num_rows > 0) {
  echo "<table><tr><th>Name</th><th>Position</th><th>SalaryPerDay</th><th>Date</><th>Salary</th><th>Actions</th></tr>";
  while($row = $result->fetch_assoc()) {
    $salary = $row['salaryperday']*$row['date'];
    echo "<tr><td>" . $row["name"]. "</td><td>" . $row["position"]. "</td><td>" . $row["salaryperday"]. "</td><td>" . $row["date"]. "</td><td>" . $row["salary"].
    "</td><td><a href='update.php?id=".$row["name"]."'>Edit</a> | <a href='delete.php?id=".$row["name"]."'>Delete</a></td></tr>";
  }
  echo "</table>";
} else {
  echo "0 results";
}
?>