
<?php

$conn = mysqli_connect("localhost", "root", "", "attendance");

$group_id = $_GET['group_id'];

$sql = "SELECT * FROM student WHERE group_id = '$group_id'";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

    echo $row['first_name'] . " ";
    echo $row['last_name'] . "<br>";

}

?>
