<?php
include "config.php";
$d = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM matakuliah WHERE id=$_GET[id]"));
?>

<form method="post" action="update.php">
<input type="hidden" name="id" value="<?php echo $d['id']; ?>">
Kode: <input name="kode" value="<?php echo $d['kode']; ?>"><br>
Nama: <input name="nama" value="<?php echo $d['nama']; ?>"><br>
SKS: <input name="sks" value="<?php echo $d['sks']; ?>"><br>
<button type="submit">Update</button>
</form>
