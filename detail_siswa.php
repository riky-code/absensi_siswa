
<?php
require_once "koneksi.php";
wajibLogin();

// Ambil ID siswa dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("ID siswa tidak valid.");
}

// Ambil data siswa
$stmt = mysqli_prepare($conn,
    "SELECT * FROM siswa WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$siswa = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
);

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

// Hitung rekap absensi
$stmtRekap = mysqli_prepare($conn,
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'Hadir'), 0) AS hadir,
        COALESCE(SUM(status = 'Izin'), 0) AS izin,
        COALESCE(SUM(status = 'Sakit'), 0) AS sakit,
        COALESCE(SUM(status = 'Alpa'), 0) AS alpa
     FROM absensi
     WHERE siswa_id = ?"
);

mysqli_stmt_bind_param($stmtRekap, "i", $id);
mysqli_stmt_execute($stmtRekap);

$rekap = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmtRekap)
);

// Ambil riwayat absensi
$stmtRiwayat = mysqli_prepare($conn,
    "SELECT tanggal, status, keterangan
     FROM absensi
     WHERE siswa_id = ?
     ORDER BY tanggal DESC"
);

mysqli_stmt_bind_param($stmtRiwayat, "i", $id);
mysqli_stmt_execute($stmtRiwayat);

$riwayat = mysqli_stmt_get_result($stmtRiwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>ABSENSI</h2>
    <p class="sidebar-subtitle">SISTEM SEKOLAH</p>

    <a href="index.php">Dashboard</a>
    <a class="active" href="siswa.php">Data Siswa</a>
    <a href="absensi.php">Absensi</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h2>Detail Profil Siswa</h2>
            <p>Informasi dan riwayat kehadiran siswa</p>
        </div>
    </div>

    <div class="panel">

        <h3>Identitas Siswa</h3>

        <table>
            <tr>
                <th>NIS</th>
                <td><?= aman($siswa['nis']) ?></td>
            </tr>

            <tr>
                <th>Nama Siswa</th>
                <td><?= aman($siswa['nama']) ?></td>
            </tr>

            <tr>
                <th>Kelas</th>
                <td><?= aman($siswa['kelas']) ?></td>
            </tr>
        </table>

    </div>

    <div class="panel">

        <h3>Rekap Kehadiran</h3>

        <table>
            <tr>
                <th>Total Absensi</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
            </tr>

            <tr>
                <td><?= $rekap['total'] ?></td>
                <td><?= $rekap['hadir'] ?></td>
                <td><?= $rekap['izin'] ?></td>
                <td><?= $rekap['sakit'] ?></td>
                <td><?= $rekap['alpa'] ?></td>
            </tr>
        </table>

    </div>

    <div class="panel">

        <h3>Riwayat Absensi</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($riwayat) > 0):
                while ($r = mysqli_fetch_assoc($riwayat)):
            ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= date('d-m-Y', strtotime($r['tanggal'])) ?>
                </td>

                <td>
                    <span class="status status-<?= strtolower($r['status']) ?>">
                        <?= aman($r['status']) ?>
                    </span>
                </td>

                <td><?= aman($r['keterangan']) ?></td>
            </tr>

            <?php
                endwhile;
            else:
            ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    Belum ada riwayat absensi.
                </td>
            </tr>

            <?php endif; ?>

        </table>

        <br>

        <a href="siswa.php">
            <button type="button">Kembali ke Data Siswa</button>
        </a>

    </div>

</div>

</body>
</html>
