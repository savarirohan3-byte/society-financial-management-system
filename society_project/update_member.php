<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM MEMBER WHERE MEMBER_ID = :id";
$stmt = oci_parse($conn, $sql);
oci_bind_by_name($stmt, ":id", $id);
oci_execute($stmt);

$row = oci_fetch_array($stmt, OCI_ASSOC);
?>

<h2>Update Member</h2>

<form action="update_process.php" method="post">
    ID: <input type="number" name="id" value="<?php echo $row['MEMBER_ID']; ?>" readonly><br><br>
    Name: <input type="text" name="name" value="<?php echo $row['NAME']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $row['PHONE']; ?>"><br><br>
    Address: <input type="text" name="address" value="<?php echo $row['ADDRESS']; ?>"><br><br>

    <button type="submit">Update</button>
</form>

<br><a href="index.html">Back</a>