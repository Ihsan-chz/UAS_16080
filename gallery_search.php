<?php
include "koneksi.php";
$key = $_POST['key'] ?? '';
$sql = "SELECT * FROM gallery WHERE judul LIKE '%$key%' ORDER BY tanggal DESC";
$q = $conn->query($sql);
$no=1;

while($r=$q->fetch_assoc()){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['judul'] ?></td>
<td><img src="img/<?= $r['gambar'] ?>" width="100"></td>
<td>
    <a href="gallery_delete.php?id=<?= $r['id'] ?>" class="badge bg-danger">Hapus</a>
</td>
</tr>
<?php } ?>
