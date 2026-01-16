<?php
$username = $_SESSION['username'];
$sql = $conn->prepare("SELECT * FROM user WHERE username=?");
$sql->bind_param("s", $username);
$sql->execute();
$data = $sql->get_result()->fetch_assoc();
?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" class="form-control" value="<?= $data['username'] ?>" readonly>
    </div>

    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label>Foto Profil</label><br>
        <?php if($data['foto'] != ''): ?>
            <img src="img/<?= $data['foto'] ?>" width="100" class="mb-2"><br>
        <?php endif; ?>
        <input type="file" name="foto" class="form-control">
    </div>

    <button name="update" class="btn btn-danger">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $password = $_POST['password'];
    $foto = $data['foto'];

    if($_FILES['foto']['name'] != ''){
        $foto = time().$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "img/".$foto);
    }

    if($password != ''){
        $password = md5($password);
        $stmt = $conn->prepare("UPDATE user SET password=?, foto=? WHERE username=?");
        $stmt->bind_param("sss", $password, $foto, $username);
    } else {
        $stmt = $conn->prepare("UPDATE user SET foto=? WHERE username=?");
        $stmt->bind_param("ss", $foto, $username);
    }

    $stmt->execute();
    echo "<script>alert('Profile diperbarui');location='admin.php?page=profile'</script>";
}
?>
