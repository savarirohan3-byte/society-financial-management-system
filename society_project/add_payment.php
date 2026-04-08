<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pid = $_POST['payment_id'];
    $mid = $_POST['member_id'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO MAINTENANCE 
            VALUES (:pid, :mid, :amount, SYSDATE)";

    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ":pid", $pid);
    oci_bind_by_name($stmt, ":mid", $mid);
    oci_bind_by_name($stmt, ":amount", $amount);

    $result = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    if ($result) {
        echo "<h3>Payment Added Successfully!</h3>";
    } else {
        $e = oci_error($stmt);
        echo "Error: " . $e['message'];
    }

    echo "<br><a href='index.html'>Back</a>";
    exit;
}
?>

<h2>Add Maintenance Payment</h2>

<form method="post">
    Payment ID: <input type="number" name="payment_id" required><br><br>
    Member ID: <input type="number" name="member_id" required><br><br>
    Amount: <input type="number" name="amount" required><br><br>

    <button type="submit">Add Payment</button>
</form>

<br>
<a href="index.html">Back</a>