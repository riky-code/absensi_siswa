<?php
require_once "koneksi.php";
wajibLogin();

$tanggal = date('Y-m-d');

$totalSiswa = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM siswa")
)['total'];

function jumlahStatus($conn, $status) {
    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total FROM absensi
         WHERE tanggal=? AND status=?"
    );
    $tanggal = date('Y-m-d');
    mysqli_stmt_bind_param($stmt, "ss", $tanggal, $status);
    mysqli_stmt_execute($stmt);

    return mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    )['total'];
}

$hadir = jumlahStatus($conn, 'Hadir');
$izin  = jumlahStatus($conn, 'Izin');
$sakit = jumlahStatus($conn, 'Sakit');
$alpa  = jumlahStatus($conn, 'Alpa');

$data = mysqli_query($conn,
    "SELECT a.*, s.nama, s.kelas
     FROM absensi a
     JOIN siswa s ON s.id=a.siswa_id
     WHERE a.tanggal='$tanggal'
     ORDER BY s.nama"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Absensi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>ABSENSI</h2>
    <p class="sidebar-subtitle">SISTEM SEKOLAH</p>

    <a class="active" href="index.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="absensi.php">Absensi</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang, <?= aman($_SESSION['username']) ?>!</p>
        </div>
        <div><?= date('d-m-Y') ?></div>
    </div>

    <div class="cards">
        <div class="card">
            <p>Total Siswa</p>
            <h1><?= $totalSiswa ?></h1>
        </div>

        <div class="card">
            <p>Hadir</p>
            <h1><?= $hadir ?></h1>
        </div>

        <div class="card">
            <p>Izin</p>
            <h1><?= $izin ?></h1>
        </div>

        <div class="card">
            <p>Sakit</p>
            <h1><?= $sakit ?></h1>
        </div>

        <div class="card">
            <p>Alpa</p>
            <h1><?= $alpa ?></h1>
        </div>
    </div>

    <div class="panel">
        <h3>Rekap Absensi Hari Ini</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Status</th>
            </tr>

            <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= aman($row['nama']) ?></td>
                <td><?= aman($row['kelas']) ?></td>
                <td>
                    <span class="status status-<?= strtolower($row['status']) ?>">
    <?= aman($row['status']) ?>
</span>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if(mysqli_num_rows($data)==0): ?>
            <tr><td colspan="4">Belum ada absensi hari ini.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>