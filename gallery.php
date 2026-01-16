<button class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#tambah">Tambah Gallery</button>
<input type="text" id="searchGallery" class="form-control mb-3" placeholder="Cari Gallery">

<table class="table">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Judul</th>
<th>Gambar</th>
<th>Aksi</th>
</tr>
</thead>
<tbody id="resultGallery"></tbody>
</table>

<script>
function loadGallery(key=''){
    $.post("gallery_search.php",{key:key},function(data){
        $("#resultGallery").html(data);
    })
}
loadGallery();

$("#searchGallery").keyup(function(){
    loadGallery($(this).val());
})
</script>
<div class="modal fade" id="tambah">
<div class="modal-dialog">
<form method="post" enctype="multipart/form-data">
<div class="modal-content">
<div class="modal-body">
<input type="text" name="judul" class="form-control mb-2" placeholder="Judul">
<input type="file" name="gambar" class="form-control">
</div>
<div class="modal-footer">
<button name="simpan" class="btn btn-danger">Simpan</button>
</div>
</div>
</form>
</div>
</div>

<?php
if(isset($_POST['simpan'])){
$judul=$_POST['judul'];
$gambar=time().$_FILES['gambar']['name'];
move_uploaded_file($_FILES['gambar']['tmp_name'],"img/".$gambar);
$tanggal=date("Y-m-d H:i:s");

$conn->query("INSERT INTO gallery VALUES(null,'$judul','$gambar','$tanggal')");
echo "<script>location='admin.php?page=gallery'</script>";
}
?>
