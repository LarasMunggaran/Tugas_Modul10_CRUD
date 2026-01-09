<?php
include "config.php";

mysqli_query($conn,"UPDATE matakuliah SET 
  kode='$_POST[kode]',
  nama='$_POST[nama]',
  sks='$_POST[sks]'
  WHERE id='$_POST[id]'");

header("Location: matakuliah.php");
?>
