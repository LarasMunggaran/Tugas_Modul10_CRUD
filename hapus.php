<?php
include "config.php";
mysqli_query($conn,"DELETE FROM matakuliah WHERE id=$_GET[id]");
header("Location: matakuliah.php");
?>