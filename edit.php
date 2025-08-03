<?php
$conn = new mysqli("localhost", "root", "", "form_handling");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM test WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $number = $_POST['number'] ?? '';

    $update = "UPDATE test SET name='$name', email='$email', number='$number' WHERE id=$id";
    if ($conn->query($update) === TRUE) {
        header("Location: view.php");
        exit();
    } else {
        echo "Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Record</title>
</head>
<body>
  <h2>Edit User</h2>
  <form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    <label>Number:</label><br>
    <input type="text" name="number" value="<?php echo $row['number']; ?>"><br><br>
    <input type="submit" value="Update">
  </form>
</body>
</html>
