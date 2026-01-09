<?php
session_start();
if(!isset($_SESSION['user'])) die("Silakan login dulu");
include "config.php";
?>

<h2>Daftar Mata Kuliah</h2>
<a href="tambah.php">Tambah</a> | 
<a href="logout.php">Logout</a>
<br><br>

<table border="1" cellpadding="5">
<tr>
  <th>Kode</th><th>Nama</th><th>SKS</th><th>Aksi</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM matakuliah");
while($d=mysqli_fetch_assoc($data)){
echo "
<tr>
<td>$d[kode]</td>
<td>$d[nama]</td>
<td>$d[sks]</td>
<td>
<a href='edit.php?id=$d[id]'>Edit</a> |
<a href='hapus.php?id=$d[id]'>Hapus</a>
</td>
</tr>";
}
?>
</table>
