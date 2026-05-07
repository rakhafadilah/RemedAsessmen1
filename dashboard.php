<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Smart Flood Sensor - Overview</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

<div class="app-container">

    <!-- Navbar -->
    <div class="top-navbar">
        <h2>🌊 SmartFlood Overview</h2>
        <div>
            <span style="margin-right: 20px; font-weight: 600; color: #2b3674;">Halo, <?= $_SESSION['user']; ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>Data Keseluruhan</h1>
                <p>Tampilan tabel ringkas untuk seluruh sensor.</p>
            </div>
            <a href="tambah_data.php" style="text-decoration: none;">
                <button class="btn-submit" style="width: auto; padding: 12px 24px; margin-top: 0;">+ Tambah Laporan Baru</button>
            </a>
        </div>

        <div class="card">
            <h3 class="card-title">Daftar Log Sensor</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Foto Bukti</th>
                            <th>Data Lokasi Sungai</th>
                            <th>Status Terkini</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $data = $conn->query("SELECT * FROM monitoring ORDER BY id DESC");
                        while($row = $data->fetch_assoc()):
                        ?>
                        <tr>
                            <td>
                                <?php if($row['foto_bukti']): ?>
                                    <img src="uploads/<?= $row['foto_bukti']; ?>" class="img-table">
                                <?php else: ?>
                                    <span style="font-size:0.8rem; color:#a3aed1;">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $row['lokasi_sungai']; ?></td>
                            <td>
                                <!-- Menggunakan class badge yang sama dari CSS -->
                                <span class="<?= ($row['status_banjir'] == 'Aman' || $row['status_banjir'] == 1) ? 'status-aman' : (($row['status_banjir'] == 'Siaga' || $row['status_banjir'] == 2) ? 'status-siaga' : 'status-bahaya'); ?>">
                                    <?= $row['status_banjir']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_data.php?id=<?= $row['id']; ?>" class="action-link btn-edit">Edit</a>
                                <a href="hapus_data.php?id=<?= $row['id']; ?>" class="action-link btn-delete" onclick="return confirm('Hapus log ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

</body>
</html>