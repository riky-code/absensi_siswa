<?php
require_once "koneksi.php";
wajibLogin();

if (isset($_POST['simpan'])) {
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO siswa (nis,nama,kelas) VALUES (?,?,?)"
    );

    mysqli_stmt_bind_param($stmt, "sss", $nis, $nama, $kelas);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: siswa.php?pesan=berhasil");
        exit;
    } else {
        $error = "Gagal menyimpan. Pastikan NIS belum digunakan.";
    }
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn, "DELETE FROM siswa WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: siswa.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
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
            <h2>Data Siswa</h2>
            <p>Kelola data siswa sekolah</p>
        </div>
    </div>

    <div class="panel">
        <h3>Tambah Siswa</h3>

        <?php if(isset($error)): ?>
            <p class="error"><?= aman($error) ?></p>
        <?php endif; ?>

        <?php if(isset($_GET['pesan'])): ?>
            <p class="success">Data siswa berhasil ditambahkan.</p>
        <?php endif; ?>

        <form method="POST" class="form-grid">
            <input type="text" name="nis" placeholder="NIS" required>
            <input type="text" name="nama" placeholder="Nama siswa" required>
            <input type="text" name="kelas" placeholder="Kelas" required>
            <button type="submit" name="simpan">Tambah Siswa</button>
        </form>
    </div>

    <div class="panel">
        <h3>Daftar Siswa</h3>

        <table>
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
                <th>Detail</th>
            </tr>

             <?php $no=1; while($s=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= aman($s['nis']) ?></td>
                <td><?= aman($s['nama']) ?></td>
                <td><?= aman($s['kelas']) ?></td>
                <td>
    <a class="btn-delete"
       onclick="return confirm('Yakin ingin menghapus siswa ini?')"
       href="?hapus=<?= $s['id'] ?>">Hapus</a>
</td>

<td>
    <a class="btn-detail"
   href="detail_siswa.php?id=<?= (int)$s['id'] ?>">
    Lihat Detail
</a>
</td>
            </tr>
            <?php endwhile; ?>

            <?php if(mysqli_num_rows($data)==0): ?>
            <tr><td colspan="6">Belum ada data siswa.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>