<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'App.php';
$app = new Smartflood_sensor();

if (isset($_GET['hapus'])) {
    $app->hapusData($_GET['hapus']);
    $_SESSION['success'] = "Data berhasil dihapus!";
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $app->simpanData($_POST, $_FILES);
    $_SESSION['success'] = "Data berhasil disimpan!";
    header("Location: index.php");
    exit;
}

$edit = [
    "id"=>"",
    "lokasi_sungai"=>"",
    "waktu_pengukuran"=>"",
    "tinggi_air"=>"",
    "status_banjir"=>"",
    "deskripsi"=>"",
    "foto_bukti"=>""
];

if (isset($_GET['edit'])) {
    $edit = $app->ambilSatuData($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Smart Flood Sensor - Dashboard</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

<div class="app-container">

    <!-- Navbar -->
    <div class="top-navbar">
        <h2>🌊 SmartFlood</h2>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <div class="page-header">
            <h1>Dashboard Monitoring</h1>
            <p>Selamat datang kembali, <strong><?= $_SESSION['username']; ?></strong>. Berikut adalah data terkini.</p>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert-success">
                <?= $_SESSION['success']; ?>
            </div>
        <?php unset($_SESSION['success']); endif; ?>

        <!-- Grid Layout (Kiri Form, Kanan Tabel) -->
        <div class="grid-layout">
            
            <!-- FORM CARD -->
            <div class="card">
                <h3 class="card-title">Input Data Baru</h3>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                    <input type="hidden" name="foto_lama" value="<?= $edit['foto_bukti']; ?>">

                    <div class="form-group">
                        <label>Lokasi Sungai</label>
                        <input type="text" class="form-control" name="lokasi_sungai" value="<?= $edit['lokasi_sungai']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Waktu Pengukuran</label>
                        <input type="text" class="form-control" name="waktu_pengukuran" value="<?= $edit['waktu_pengukuran']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Tinggi Air (cm)</label>
                        <input type="number" class="form-control" name="tinggi_air" value="<?= $edit['tinggi_air']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Status Banjir</label>
                        <small>Kalkulasi otomatis berdasarkan tinggi air</small>
                        <input type="text" class="form-control"
                        value="<?=
                            ($edit['tinggi_air'] ?? 0) <= 50 ? 'Aman' :
                            (($edit['tinggi_air'] ?? 0) <= 100 ? 'Siaga' : 'Bahaya')
                        ?>" disabled style="background-color: #eef2fa; font-weight: 600;">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Kejadian</label>
                        <input type="text" class="form-control" name="deskripsi" value="<?= $edit['deskripsi']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Unggah Foto Bukti</label>
                        <input type="file" class="form-control" name="foto_bukti" style="padding: 9px 15px;">
                    </div>

                    <button type="submit" name="simpan" class="btn-submit">Simpan Laporan</button>
                </form>
            </div>

            <!-- TABLE CARD -->
            <div class="card">
                <h3 class="card-title">Riwayat Data Monitoring</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Tinggi</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = $app->tampilkanData();

                            if ($data->num_rows == 0) {
                                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data laporan</td></tr>";
                            } else {
                                while($row = $data->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $row['lokasi_sungai']; ?></td>
                                <td><?= $row['waktu_pengukuran']; ?></td>
                                <td><strong><?= $row['tinggi_air']; ?></strong> cm</td>

                                <td>
                                <?php
                                if ($row['status_banjir'] == 1) {
                                    echo "<span class='status-aman'>Aman</span>";
                                } elseif ($row['status_banjir'] == 2) {
                                    echo "<span class='status-siaga'>Siaga</span>";
                                } else {
                                    echo "<span class='status-bahaya'>Bahaya</span>";
                                }
                                ?>
                                </td>

                                <td><?= $row['deskripsi']; ?></td>

                                <td>
                                <?php if($row['foto_bukti'] && file_exists("uploads/".$row['foto_bukti'])): ?>
                                    <img src="uploads/<?= $row['foto_bukti']; ?>" class="img-table">
                                <?php else: ?>
                                    <span style="font-size:0.8rem; color:#a3aed1;">No Image</span>
                                <?php endif; ?>
                                </td>

                                <td>
                                    <a href="?edit=<?= $row['id']; ?>" class="action-link btn-edit">Edit</a>
                                    <a href="?hapus=<?= $row['id']; ?>" class="action-link btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div> <!-- End Grid Layout -->
    </div> <!-- End Main Content -->
</div> <!-- End App Container -->

</body>
</html>