<?php
$con = mysqli_connect('localhost', 'root', '', 'sanja');
if (!$con) {
    echo "fail";
    die(mysqli_error($con));
}
?>