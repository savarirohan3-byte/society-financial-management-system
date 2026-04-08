<?php
include 'db.php';

$sql = "SELECT * FROM MEMBER";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);

echo "<h2>Select Member to Delete</h2>";

while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
    echo "ID: ".$row['MEMBER_ID']." - ".$row['NAME'];
    echo " <a href='delete_member.php?id=".$row['MEMBER_ID']."'>Delete</a><br><br>";
}
?>

<a href="index.html">Back</a>