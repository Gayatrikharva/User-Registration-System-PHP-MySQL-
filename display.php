<html>
    <head>
        <title>Display</title>
        <style>
            body {
                background: blueviolet;
                color: white;
                font-family: Arial, sans-serif;
            }
            table {
                background-color: white;
                color: black;
                border-collapse: collapse;
                width: 80%;
            }
            th, td {
                padding: 10px;
                text-align: center;
                border: 1px solid black;
            }
            th {
                background-color: crimson;
                color: white;
            }
        </style>
    </head>
<body>
<?php
include("connection.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$query = "SELECT * FROM form";
$data = mysqli_query($conn, $query);

$total = mysqli_num_rows($data);

if ($total > 0) {
    echo "<h2 align='center'><mark>All the records</mark></h2>";
    echo "<center><table>";
    echo "<tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
                <td>".$row['fname']."</td>
                <td>".$row['lname']."</td>
                <td>".$row['gender']."</td>
                <td>".$row['email']."</td>
                <td>".$row['phone']."</td>
                <td>".$row['address']."</td>
              </tr>";
    }
    echo "</table></center>";
} else {
    echo "<h3 align='center'>No records found</h3>";
}
?>
</body>
</html>
