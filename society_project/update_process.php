<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$sql = "UPDATE MEMBER 
        SET NAME = :name, PHONE = :phone, ADDRESS = :address 
        WHERE MEMBER_ID = :id";

$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ":name", $name);
oci_bind_by_name($stmt, ":phone", $phone);
oci_bind_by_name($stmt, ":address", $address);
oci_bind_by_name($stmt, ":id", $id);

oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

echo "Member Updated Successfully!";
echo "<br><a href='view_members.php'>Back</a>";
?>
