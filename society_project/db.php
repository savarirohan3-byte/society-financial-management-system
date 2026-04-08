<?php
$conn = oci_connect("system", "1234", "localhost:1521/XEPDB1");

if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}
?>