<?php
session_start();
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = $_POST['material_name'];
    
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];

    $sql = "
    INSERT INTO materials
    (
        material_name,
        quantity,
        unit
    )
    VALUES
    (
        '$name',
        '$quantity',
        '$unit'
    )";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<h2>Add Material</h2>

<form method="POST">

Material Name
<br>
<input
    type="text"
    name="material_name"
    required
>
<br><br>


Quantity
<br>
<input
    type="number"
    name="quantity"
    required
>
<br><br>

Unit
<br>
<input
    type="text"
    name="unit"
    required
>
<br><br>

<button type="submit">
Save
</button>

</form>