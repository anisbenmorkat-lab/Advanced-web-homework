
<?php

session_start();

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['username']) ||
    !isset($_SESSION['role'])) {

    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "prof") {

    if ($_SESSION['role'] == "student") {
        header("Location: student.php");
    }
    else {
        header("Location: admin.php");
    }

    exit();
}

?>

<!DOCTYPE html>
<html>
<body>

<h2>Professor Session Page</h2>

<p>Welcome Professor</p>

</body>
</html>
