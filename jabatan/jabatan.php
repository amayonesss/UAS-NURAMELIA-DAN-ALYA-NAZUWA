<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
    exit;
}
include '../koneksi.php';


$queryTotal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jabatan");
$totalJabatan = mysqli_fetch_assoc($queryTotal)['total'];


$queryGaji = mysqli_query($koneksi, 
    "SELECT 
        SUM(gaji_pokok) as total_pokok,
        SUM(tunjangan) as total_tunjangan,
        SUM(gaji_pokok + tunjangan) as total_keseluruhan
    FROM jabatan");
$totalGaji = mysqli_fetch_assoc($queryGaji);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jabatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            font-family: 'Segoe UI', sans-serif;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
            padding: 25px;
            margin-top: 30px;
            transition: all 0.3s ease;
        }

        .header-title {
            font-weight: 700;
            color: #4e73df;
            position: relative;
            padding-bottom: 10px;
        }

        .header-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #4e73df, #1cc88a);
            border-radius: 2px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .total-jabatan { 
            border-left-color: #4e73df;
            background: linear-gradient(to right, rgba(78, 115, 223, 0.05), white);
        }
        
        .total-gaji { 
            border-left-color: #1cc88a;
            background: linear-gradient(to right, rgba(28, 200, 138, 0.05), white);
        }
        
        .total-tunjangan { 
            border-left-color: #36b9cc;
            background: linear-gradient(to right, rgba(54, 185, 204, 0.05), white);
        }
        
        .gaji-keseluruhan { 
            border-left-color: #f6c23e;
            background: linear-gradient(to right, rgba(246, 194, 62, 0.05), white);
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-number {
            font-size: 22px;
            font-weight: bold;
            color: #4e73df;
            margin-bottom: 5px;
        }

        .stat-title {
            font-size: 14px;
            color: #6c757d;
            font-weight: 500;
        }

        .btn-add {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(28, 200, 138, 0.2);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(28, 200, 138, 0.3);
            color: white;
            background: linear-gradient(135deg, #17a673, #148a63);
        }

        .btn-back-header {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .btn-back-header:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f6c23e, #dda20a);
            color: white;
            border: none;
            font-weight: 600;
            padding: 6px 15px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(246, 194, 62, 0.3);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74a3b, #be2617);
            color: white;
            border: none;
            font-weight: 600;
            padding: 6px 15px;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(231, 74, 59, 0.3);
            color: white;
        }

        .table-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            margin-top: 20px;
        }

        .table thead {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
            text-align: center;
        }

        .table tbody tr {
            transition: all 0.2s ease;
            text-align: center;
        }

        .table tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #eee;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }

        .badge-active {
            background: rgba(28, 200, 138, 0.15);
            color: #17a673;
        }

        .gaji-cell {
            font-weight: 600;
            color: #2e59d9;
        }

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .no-data i {
            font-size: 48px;
            color: #e3e6f0;
            margin-bottom: 15px;
        }

        .search-box {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .form-control {
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }

        .welcome-text {
            color: #6c757d;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .user-info {
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.1), rgba(28, 200, 138, 0.1));
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .header-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-info {
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.08), rgba(28, 200, 138, 0.08));
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #4e73df;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">

        <div class="user-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="header-title mb-1">Data Jabatan</h4>
                    <p class="welcome-text mb-0">
                        <i class="fas fa-user me-1"></i> Selamat datang, <strong><?= $_SESSION['username']; ?></strong> 
                        | <i class="fas fa-calendar-alt me-1 ms-2"></i> <?= date('d F Y'); ?>
                    </p>
                </div>
                <div class="header-buttons">
                    <a href="../dashboard.php" class="btn btn-back-header">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                    <a href="tambah.php" class="btn btn-add">
                        <i class="fas fa-plus-circle me-1"></i> Tambah Jabatan
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card total-jabatan">
                    <div class="stat-icon text-primary">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number"><?= $totalJabatan ?></div>
                    <div class="stat-title">Total Jabatan</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card total-gaji">
                    <div class="stat-icon text-success">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number">Rp <?= number_format($totalGaji['total_pokok'], 0, ',', '.') ?></div>
                    <div class="stat-title">Total Gaji Pokok</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card total-tunjangan">
                    <div class="stat-icon text-info">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="stat-number">Rp <?= number_format($totalGaji['total_tunjangan'], 0, ',', '.') ?></div>
                    <div class="stat-title">Total Tunjangan</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card gaji-keseluruhan">
                    <div class="stat-icon text-warning">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <div class="stat-number">Rp <?= number_format($totalGaji['total_keseluruhan'], 0, ',', '.') ?></div>
                    <div class="stat-title">Total Keseluruhan</div>
                </div>
            </div>
        </div>

        <div class="search-box">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <input type="text" id="searchInput" class="form-control" 
                           placeholder="Cari jabatan, gaji, atau tunjangan...">
                </div>
                <div class="col-md-2">
                    <select id="sortSelect" class="form-select">
                        <option value="">Urutkan</option>
                        <option value="nama_asc">Nama (A-Z)</option>
                        <option value="nama_desc">Nama (Z-A)</option>
                        <option value="gaji_asc">Gaji (Terendah)</option>
                        <option value="gaji_desc">Gaji (Tertinggi)</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-primary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table table-hover mb-0" id="jabatanTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Jabatan</th>
                        <th width="20%">Gaji Pokok</th>
                        <th width="20%">Tunjangan</th>
                        <th width="15%">Total Gaji</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY nama_jabatan ASC");
                $hasData = false;
                
                while ($data = mysqli_fetch_array($query)) {
                    $hasData = true;
                    $total = $data['gaji_pokok'] + $data['tunjangan'];
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #4e73df, #1cc88a); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($data['nama_jabatan']) ?></strong>
                                    <div class="small text-muted">ID: J<?= str_pad($data['id_jabatan'], 3, '0', STR_PAD_LEFT) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="gaji-cell">Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?></td>
                        <td class="gaji-cell">Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?></td>
                        <td>
                            <div class="gaji-cell">Rp <?= number_format($total, 0, ',', '.') ?></div>
                            <div class="small text-muted">Per bulan</div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="edit.php?id=<?= $data['id_jabatan'] ?>" 
                                   class="btn btn-warning btn-sm me-1"
                                   data-bs-toggle="tooltip" title="Edit Jabatan">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapus.php?id=<?= $data['id_jabatan'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus jabatan <?= addslashes($data['nama_jabatan']) ?>?')"
                                   data-bs-toggle="tooltip" title="Hapus Jabatan">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                
                <?php if (!$hasData): ?>
                    <tr>
                        <td colspan="6">
                            <div class="no-data">
                                <i class="fas fa-briefcase-slash"></i>
                                <h5 class="mt-3">Belum ada data jabatan</h5>
                                <p class="text-muted mb-0">Tambahkan jabatan pertama Anda dengan mengklik tombol "Tambah Jabatan"</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>


        <div class="footer-info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Info:</strong> Total <?= $totalJabatan ?> jabatan dengan pengeluaran bulanan sebesar 
                    Rp <?= number_format($totalGaji['total_keseluruhan'], 0, ',', '.') ?>
                </div>
                <div class="text-muted small">
                    <i class="fas fa-database me-1"></i> Data diperbarui: <?= date('H:i') ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#jabatanTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

document.getElementById('sortSelect').addEventListener('change', function() {
    const sortBy = this.value;
    const tbody = document.querySelector('#jabatanTable tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        let aVal, bVal;
        
        switch(sortBy) {
            case 'nama_asc':
                aVal = a.cells[1].textContent;
                bVal = b.cells[1].textContent;
                return aVal.localeCompare(bVal);
                
            case 'nama_desc':
                aVal = a.cells[1].textContent;
                bVal = b.cells[1].textContent;
                return bVal.localeCompare(aVal);
                
            case 'gaji_asc':
                aVal = parseInt(a.cells[4].textContent.replace(/[^\d]/g, ''));
                bVal = parseInt(b.cells[4].textContent.replace(/[^\d]/g, ''));
                return aVal - bVal;
                
            case 'gaji_desc':
                aVal = parseInt(a.cells[4].textContent.replace(/[^\d]/g, ''));
                bVal = parseInt(b.cells[4].textContent.replace(/[^\d]/g, ''));
                return bVal - aVal;
                
            default:
                return 0;
        }
    });
    
 
    rows.forEach(row => tbody.appendChild(row));
});

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('sortSelect').value = '';
    
    const rows = document.querySelectorAll('#jabatanTable tbody tr');
    rows.forEach(row => row.style.display = '');
}

document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.stat-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate__animated', 'animate__fadeInUp');
    });
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

</body>
</html>