<?php
session_start();
include "../config/database.php";

$request_id = $_GET['id'];

$request = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "
        SELECT *
        FROM material_requests
        WHERE request_id = $request_id
        "
    )
);

$material_id = $request['material_id'];
$quantity = $request['quantity'];
$user_id = $_SESSION['user_id'];

$material = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "
        SELECT *
        FROM materials
        WHERE material_id = $material_id
        "
    )
);

if($material['quantity'] < $quantity)
{
    die("Insufficient stock.");
}

mysqli_query(
    $conn,
    "
    UPDATE materials
    SET quantity = quantity - $quantity
    WHERE material_id = $material_id
    "
);

mysqli_query(
    $conn,
    "
    UPDATE material_requests
    SET status='Released'
    WHERE request_id=$request_id
    "
);

mysqli_query(
    $conn,
    "
    INSERT INTO stock_transactions
    (
        material_id,
        user_id,
        transaction_type,
        quantity,
        remarks
    )
    VALUES
    (
        '$material_id',
        '$user_id',
        'Released',
        '$quantity',
        'Released to Engineering'
    )
    "
);

echo "Materials released successfully.";

?>