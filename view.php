<?php
// Connect to DB
$host = "localhost";
$username = "root";
$password = "";
$dbname = "form_handling";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Fetch data
$sql = "SELECT * FROM test";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Records</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    table {
      width: 80%;
      margin: 40px auto;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: center;
    }
    th {
      background-color: #f5f5f5;
    }
    h2 {
      text-align: center;
    }
  </style>
</head>
<body>

<h2>📋 Registered Users</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Number</th>
  </tr>

<?php
if ($result->num_rows > 0) {
    // Output each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["name"] . "</td>
                <td>" . $row["email"] . "</td>
                <td>" . $row["number"] . "</td>

              <a href='edit.php?id=" . $row["id"] . "'>Edit</a> |
              <a href='delete.php?id=" . $row["id"] . "' onclick=\"return confirm('Are you sure?')\">Delete</a>

              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
}

$conn->close();
?>

</table>

</body>
</html>
