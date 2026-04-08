<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

/* CHECK FORM SUBMISSION */
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "<h3>Please use the Add Member form</h3>";
    echo "<a href='add_member.html'>Go to Add Member</a>";
    exit;
}

/* GET DATA SAFELY */
$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

/* VALIDATE */
if ($id == '' || $name == '' || $phone == '' || $address == '') {
    echo "All fields are required!";
    echo "<br><a href='add_member.html'>Back</a>";
    exit;
}

/* INSERT */
$sql = "INSERT INTO MEMBER VALUES (:id, :name, :phone, :address)";
$stmt = oci_parse($conn, $sql);

oci_bind_by_name($stmt, ":id", $id);
oci_bind_by_name($stmt, ":name", $name);
oci_bind_by_name($stmt, ":phone", $phone);
oci_bind_by_name($stmt, ":address", $address);

$result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

/* RESULT */
if ($result) {
    echo "<h3>Member Added Successfully!</h3>";
} else {
    $e = oci_error($stmt);
    echo "Error: " . $e['message'];
}

echo "<br><a href='index.html'>Back</a>";
?>