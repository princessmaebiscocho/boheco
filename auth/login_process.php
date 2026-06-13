<?php
session_start();
include "../config/database.php";

$username = mysqli_real_escape_string(
    $conn,
    $_POST['username']
);

$password = hash(
    "sha256",
    $_POST['password']
);

$sql = "
SELECT
    users.*,
    roles.role_name
FROM users
JOIN roles
ON users.role_id = roles.role_id
WHERE username = '$username'
AND password = '$password'
";

$result = mysqli_query(
    $conn,
    $sql
);

if (mysqli_num_rows($result) == 1)
{
    $user = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] =
        $user['user_id'];

    $_SESSION['fullname'] =
        $user['fullname'];

    $_SESSION['role_id'] =
        $user['role_id'];

    $_SESSION['role_name'] =
        $user['role_name'];

    if ($user['role_id'] == 1)
    {
        header(
            "Location: ../warehousing/dashboard.php"
        );
    }
    elseif ($user['role_id'] == 2)
    {
        header(
            "Location: ../engineering/dashboard.php"
        );
    }
    else
    {
        header(
            "Location: ../audit/dashboard.php"
        );
    }

    exit;
}
else
{
    echo "Invalid username or password.";
}
?>