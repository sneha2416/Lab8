<?php
require_once './db/conn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM client_info WHERE Client_id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: viewrecords.php?deleted=1");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
