<?php
$link = mysqli_connect("localhost", "root", "kitssozen25", "lms");
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}
?>