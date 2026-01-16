<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";


// CEK KONEKSI (biar ga error query on null)
if (!$conn) {
    die("Koneksi database belum tersedia");
}

// query article
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);
$jumlah_article = $hasil1 ? $hasil1->num_rows : 0;

// data user login
$username = $_SESSION['username'] ?? '';
$user = [];

if ($username != '') {
    $u = $conn->query("SELECT * FROM user WHERE username='$username'");
    if ($u) {
        $user = $u->fetch_assoc();
    }
}

// data gallery
$g = $conn->query("SELECT * FROM gallery");
$jumlah_gallery = $g ? $g->num_rows : 0;
?>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">

    <!-- CARD ARTICLE -->
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-newspaper"></i> Article
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2">
                            <?= $jumlah_article ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD USER -->
        <div class="card p-3 mb-3 text-center">
            <?php if (!empty($user['foto'])): ?>
                <img src="img/<?= $user['foto'] ?>" width="80" class="rounded-circle mx-auto mb-2">
            <?php endif; ?>
            <h5><?= $user['username'] ?? 'Admin' ?></h5>
        </div>
    </div>

    <!-- CARD GALLERY -->
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title">
                            <i class="bi bi-camera"></i> Gallery
                        </h5>
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2">
                            <?= $jumlah_gallery ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
