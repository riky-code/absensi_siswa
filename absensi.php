<?php
require_once "koneksi.php";
wajibLogin();

$tanggal = date('Y-m-d');

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO absensi (siswa_id,tanggal,status,keterangan)
         VALUES (?,?,?,?)
         ON DUPLICATE KEY UPDATE
         status=VALUES(status), keterangan=VALUES(keterangan)"
    );

    foreach ($_POST['status'] as $id => $status) {
        if (!in_array($status, ['Hadir','Izin','Sakit','Alpa'], true)) {
            continue;
        }

        $id = (int)$id;
        $keterangan = trim($_POST['keterangan'][$id] ?? '');

        mysqli_stmt_bind_param(
            $stmt, "isss", $id, $tanggal, $status, $keterangan
        );
        mysqli_stmt_execute($stmt);
    }

    header("Location: index.php?pesan=absensi_berhasil");
exit;
}

$query = mysqli_prepare($conn,
    "SELECT s.*, a.status, a.keterangan
     FROM siswa s
     LEFT JOIN absensi a
     ON s.id=a.siswa_id AND a.tanggal=?
     ORDER BY s.nama"
);
mysqli_stmt_bind_param($query, "s", $tanggal);
mysqli_stmt_execute($query);
$data = mysqli_stmt_get_result($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>ABSENSI</h2>
    <p class="sidebar-subtitle">SISTEM SEKOLAH</p>
    <a href="index.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a class="active" href="absensi.php">Absensi</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h2>Absensi Siswa</h2>
            <p>Input kehadiran siswa hari ini</p>
        </div>
        <div><?= date('d-m-Y') ?></div>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <p class="success">Absensi berhasil disimpan!</p>
    <?php endif; ?>

    <div class="panel">
        <form method="POST">
            <label>Tanggal Absensi</label>
            <input type="date" name="tanggal"
                   value="<?= aman($tanggal) ?>" required>

            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>

                <?php $no=1; while($s=mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= aman($s['nama']) ?></td>
                    <td><?= aman($s['kelas']) ?></td>
                    <td>
                        <select name="status[<?= $s['id'] ?>]">
                            <?php
                            $pilihan = ['Hadir','Izin','Sakit','Alpa'];
                            $terpilih = $s['status'] ?? 'Hadir';
                            foreach($pilihan as $p):
                            ?>
                            <option value="<?= $p ?>"
                                <?= $terpilih==$p?'selected':'' ?>>
                                <?= $p ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <input type="text"
                               name="keterangan[<?= $s['id'] ?>]"
                               value="<?= aman($s['keterangan'] ?? '') ?>"
                               placeholder="Opsional">
                    </td>
                </tr>
                <?php endwhile; ?>

                <?php if(mysqli_num_rows($data)==0): ?>
                <tr><td colspan="5">Belum ada siswa.</td></tr>
                <?php endif; ?>
            </table>

            <button type="submit" name="simpan">Simpan Absensi</button>
        </form>
    </div>
</div>

</body>
</html>