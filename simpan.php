<?php
include "config.php";

mysqli_query($conn,"INSERT INTO matakuliah VALUES(
  NULL,
  '$_POST[kode]',
  '$_POST[nama]',
  '$_POST[sks]'
)");

header("Location: matakuliah.php");
?>
