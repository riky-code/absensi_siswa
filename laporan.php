<?php
require_once "koneksi.php";
wajibLogin();

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

$stmt = mysqli_prepare($conn,
    "SELECT s.nama, s.kelas, a.tanggal, a.status, a.keterangan
     FROM absensi a
     JOIN siswa s ON s.id = a.siswa_id
     WHERE a.tanggal = ?
     ORDER BY s.nama ASC"
);

mysqli_stmt_bind_param($stmt, "s", $tanggal);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>ABSENSI</h2>
    <p class="sidebar-subtitle">SISTEM SEKOLAH</p>

    <a href="index.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="absensi.php">Absensi</a>
    <a class="active" href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h2>Laporan Absensi</h2>
            <p>Rekap kehadiran siswa berdasarkan tanggal</p>
        </div>
    </div>

    <div class="panel">

        <form method="GET" class="filter">
            <label>Pilih Tanggal:</label>

            <input type="date" name="tanggal"
                   value="<?= aman($tanggal) ?>" required>

            <button type="submit">Tampilkan</button>

            <button type="button" onclick="window.print()">
                Cetak Laporan
            </button>
        </form>

        <h3>
            Laporan Tanggal:
            <?= date('d-m-Y', strtotime($tanggal)) ?>
        </h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>

            <?php $no = 1; ?>

            <?php if (mysqli_num_rows($data) > 0): ?>

                <?php while ($r = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= aman($r['nama']) ?></td>
                        <td><?= aman($r['kelas']) ?></td>
                        <td>
                            <span class="status status-<?= strtolower($r['status']) ?>">
                                <?= aman($r['status']) ?>
                            </span>
                        </td>
                        <td><?= aman($r['keterangan']) ?></td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" style="text-align:center;">
                        Tidak ada data absensi pada tanggal ini.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

    </div>
</div>

</body>
</html>