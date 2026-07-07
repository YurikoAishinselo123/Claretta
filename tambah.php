<?php
require_once 'layout/header.php';
?>

<div class="card">
    <div class="flex justify-between align-center mb-3">
        <h2>Tambah Berita</h2>
        <a href="berita.php" class="btn btn-primary">&laquo; Kembali</a>
    </div>

    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label for="judul">Judul Berita</label>
            <input type="text" id="judul" name="judul" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="isi">Isi Berita</label>
            <textarea id="isi" name="isi" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Simpan Berita</button>
    </form>
</div>

<?php require_once 'layout/footer.php'; ?>
