<?php
require_once 'layout/header.php';
require_once 'config.php';

// Cek session login alert
if (isset($_SESSION['success_login'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success_login'] . '</div>';
    unset($_SESSION['success_login']);
}

// Ambil jumlah total berita
$res_total = $conn->query("SELECT COUNT(id) as total FROM berita");
$total_berita = $res_total->fetch_assoc()['total'];

// Ambil 5 berita terbaru
$res_recent = $conn->query("SELECT judul, tanggal, penulis FROM berita ORDER BY tanggal DESC LIMIT 5");
?>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Berita</h3>
        <div class="value"><?= $total_berita ?></div>
    </div>
    <div class="stat-card">
        <h3>Level Akses</h3>
        <div class="value" style="font-size: 1.5rem; line-height: 2.5rem;"><?= htmlspecialchars($_SESSION['level']) ?></div>
    </div>
</div>

<div class="card">
    <h2>Berita Terbaru</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($res_recent->num_rows > 0): ?>
                    <?php while($row = $res_recent->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['penulis']) ?></td>
                        <td><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center">Belum ada berita terbaru</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem;">
        <a href="berita.php" class="btn btn-primary">Kelola Semua Berita &raquo;</a>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
