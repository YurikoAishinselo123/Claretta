<?php
require_once 'layout/header.php';
require_once 'config.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = 'Berita tidak ditemukan!';
    header("Location: berita.php");
    exit();
}
$row = $result->fetch_assoc();
?>

<div class="card">
    <div class="flex justify-between align-center mb-3">
        <h2>Edit Berita</h2>
        <a href="berita.php" class="btn btn-primary">&laquo; Kembali</a>
    </div>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <div class="form-group">
            <label for="judul">Judul Berita</label>
            <input type="text" id="judul" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required>
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" class="form-control" value="<?= htmlspecialchars($row['kategori']) ?>" required>
        </div>
        <div class="form-group">
            <label for="isi">Isi Berita</label>
            <textarea id="isi" name="isi" class="form-control" required><?= htmlspecialchars($row['isi']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Update Berita</button>
    </form>
</div>

<?php require_once 'layout/footer.php'; ?>
