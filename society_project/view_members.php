<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$sql = "SELECT * FROM MEMBER";
$stmt = oci_parse($conn, $sql);

$result = oci_execute($stmt);

if (!$result) {
    $e = oci_error($stmt);
    echo "Error: " . $e['message'];
}

echo "<h2>Member List</h2>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Address</th>
      </tr>";

while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
    echo "<tr>";
    echo "<td>" . $row['MEMBER_ID'] . "</td>";
    echo "<td>" . $row['NAME'] . "</td>";
    echo "<td>" . $row['PHONE'] . "</td>";
    echo "<td>" . $row['ADDRESS'] . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<br><a href='index.html'>Back</a>";
?>