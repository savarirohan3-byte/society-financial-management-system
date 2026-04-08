<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM MEMBER WHERE MEMBER_ID = :id";
$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ":id", $id);
oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

echo "Member Deleted Successfully!";
echo "<br><a href='view_members.php'>Back</a>";
?>