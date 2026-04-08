<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

/* -------- DELETE -------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $sql = "DELETE FROM MEMBER WHERE MEMBER_ID = :id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ":id", $id);
    oci_execute($stmt);
}

/* -------- ADD -------- */
if (isset($_POST['add'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO MEMBER VALUES (:id, :name, :phone, :address)";
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ":id", $id);
    oci_bind_by_name($stmt, ":name", $name);
    oci_bind_by_name($stmt, ":phone", $phone);
    oci_bind_by_name($stmt, ":address", $address);

    oci_execute($stmt);
}

/* -------- UPDATE -------- */
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE MEMBER 
            SET NAME=:name, PHONE=:phone, ADDRESS=:address 
            WHERE MEMBER_ID=:id";

    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ":name", $name);
    oci_bind_by_name($stmt, ":phone", $phone);
    oci_bind_by_name($stmt, ":address", $address);
    oci_bind_by_name($stmt, ":id", $id);

    oci_execute($stmt);
}
?>

<h2>Society Financial Management</h2>

<!-- ADD FORM -->
<h3>Add Member</h3>
<form method="post">
    ID: <input type="number" name="id" required>
    Name: <input type="text" name="name" required>
    Phone: <input type="text" name="phone" required>
    Address: <input type="text" name="address" required>
    <button type="submit" name="add">Save</button>
</form>

<br>

<!-- TABLE -->
<h3>Member List</h3>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Actions</th>
</tr>

<?php
$sql = "SELECT * FROM MEMBER";
$stmt = oci_parse($conn, $sql);
oci_execute($stmt);

while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
?>
<tr>
<form method="post">
    <td>
        <input type="number" name="id" value="<?php echo $row['MEMBER_ID']; ?>" readonly>
    </td>
    <td>
        <input type="text" name="name" value="<?php echo $row['NAME']; ?>">
    </td>
    <td>
        <input type="text" name="phone" value="<?php echo $row['PHONE']; ?>">
    </td>
    <td>
        <input type="text" name="address" value="<?php echo $row['ADDRESS']; ?>">
    </td>
    <td>
        <button type="submit" name="update">Update</button>
        <a href="?delete=<?php echo $row['MEMBER_ID']; ?>">Delete</a>
    </td>
</form>
</tr>
<?php } ?>

</table>
