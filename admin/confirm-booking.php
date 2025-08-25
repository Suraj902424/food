<?php
include 'dbc.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $query = "UPDATE tbl_booking SET is_confirmed = 1 WHERE id = $id";
    echo mysqli_query($conn, $query) ? 'success' : 'error';
}
?>
