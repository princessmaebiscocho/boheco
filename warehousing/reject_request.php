<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query(
    $conn,
    "UPDATE material_requests
     SET status='Rejected'
     WHERE request_id=$id"
);

header("Location: requests.php");
?>