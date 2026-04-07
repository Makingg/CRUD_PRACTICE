<?php
include 'db.php';
 
 
if (isset($_GET['name'])) {
  $name = $_GET['name'];

  $stmt = $conn->prepare("SELECT * FROM employee WHERE name = ?");
  $stmt->bind_param("s", $name);
  $stmt->execute();

  $result = $stmt->get_result();
  $employee = $result->fetch_assoc();
 
}
 
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $old_name = $_GET['name']; 

  $name = $_POST['name'];
  $position = $_POST['position'];
  $salaryperday = $_POST['salaryperday'];
  $days = $_POST['date'];

  $salary = $salaryperday * $days;

  $stmt = $conn->prepare("
    UPDATE employee 
    SET name=?, position=?, salaryperday=?, date=? 
    WHERE name=?
  ");

  $stmt->bind_param("sssis", $name, $position, $salaryperday, $days, $old_name);

  if ($stmt->execute()) {
    echo "Record updated successfully";
  } else {
    echo "Error: " . $stmt->error;
  }
}
 
 
?>
<form method="POST">
  Name: <input type="text" name="name" value="<?php echo $employee['name'] ?? ''; ?>" required><br>
  Position: <input type="text" name="position" value="<?php echo $employee['position'] ?? ''; ?>" required><br>
  SalaryPerDay: <input type="number" name="salaryperday" value="<?php echo $employee['salaryperday'] ?? ''; ?>" required><br>
  Date: <input type="number" name="date" value="<?php echo $employee['date'] ?? ''; ?>" required><br>

  <input type="submit" value="Update">
</form>