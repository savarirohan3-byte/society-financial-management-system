<?php
include 'db.php';

$sql = "SELECT * FROM MAINTENANCE";

$stmt = oci_parse($conn, $sql);
oci_execute($stmt);

echo "<h2>Maintenance Payments</h2>";

echo "<table border='1'>";

echo "<tr>
<th>Payment ID</th>
<th>Member ID</th>
<th>Amount</th>
<th>Date</th>
</tr>";

while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {

echo "<tr>";

echo "<td>".$row['PAYMENT_ID']."</td>";
echo "<td>".$row['MEMBER_ID']."</td>";
echo "<td>".$row['AMOUNT']."</td>";
echo "<td>".$row['PAYMENT_DATE']."</td>";

echo "</tr>";
}

echo "</table>";

echo "<br><a href='index.html'>Back</a>";
?>