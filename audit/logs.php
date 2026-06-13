<?php
session_start();
include "../config/database.php";

$sql = "
SELECT
    al.log_id,
    al.action,
    al.log_date
FROM audit_logs al
ORDER BY al.log_date DESC
";

$result = mysqli_query($conn, $sql);
?>

<h2>Audit Logs</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Action</th>
    <th>Date</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['log_id']; ?></td>
    <td><?php echo $row['action']; ?></td>
    <td><?php echo $row['log_date']; ?></td>
</tr>

<?php } ?>

</table>