<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
}
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            font-family: 'Segoe UI', sans-serif;
        }

        .main-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
            padding: 25px;
            margin-top: 50px;
        }

        .header-title {
            font-weight: 700;
            color: #4e73df;
        }

        .btn-add {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            border: none;
            font-weight: 600;
            padding: 8px 20px;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(28, 200, 138, 0.3);
            color: white;
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            border: none;
            font-weight: 600;
            padding: 8px 20px;
            margin-right: 10px;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
            color: white;
        }

        table thead {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-tetap {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-kontrak {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .btn-action {
            padding: 4px 12px;
            font-size: 0.85rem;
            margin: 2px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f6c23e, #dda20a);
            color: white;
            border: none;
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74a3b, #be2617);
            color: white;
            border: none;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #4e73df;
        }

        .stat-title {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }

        .total-karyawan { border-left-color: #4e73df; }
        .tetap-card { border-left-color: #1cc88a; }
        .kontrak-card { border-left-color: #36b9cc; }
        .search-filter {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
        }
        
        .header-text {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">

        
        <div class="mb-4">
            <div class="header-text">
                <h4 class="header-title mb-0">
                    <i class="fas fa-users me-2"></i>Data Karyawan
                </h4>
                <p class="text-muted mb-0">Total: 
                    <?php 
                    $qTotal = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM karyawan");
                    $total = mysqli_fetch_assoc($qTotal)['total'];
                    echo $total;
                    ?> 
                    karyawan
                </p>
            </div>
            
            <div class="header-actions mt-3">
                <a href="../dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                <a href="tambah.php" class="btn btn-add">
                    <i class="fas fa-plus me-1"></i> Tambah Karyawan
                </a>
            </div>
        </div>
        
      
        <div class="search-filter">
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Cari nama karyawan..." id="searchInput">
                        <button class="btn btn-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="filterJabatan">
                        <option value="">Semua Jabatan</option>
                        <?php
                        $qJabatan = mysqli_query($koneksi, "SELECT * FROM jabatan");
                        while ($jabatan = mysqli_fetch_array($qJabatan)) {
                            echo "<option value='{$jabatan['id_jabatan']}'>{$jabatan['nama_jabatan']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="Tetap">Tetap</option>
                        <option value="Kontrak">Kontrak</option>
                    </select>
                </div>
            </div>
        </div>

     
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="karyawanTable">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Total Gaji</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no = 1;
                $query = mysqli_query($koneksi,
                    "SELECT karyawan.*, 
                            jabatan.nama_jabatan,
                            jabatan.gaji_pokok,
                            jabatan.tunjangan
                     FROM karyawan
                     JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
                     ORDER BY karyawan.nama_karyawan ASC"
                );

                while ($data = mysqli_fetch_array($query)) {
                    $total_gaji = $data['gaji_pokok'] + $data['tunjangan'];
                    $status_class = strtolower(str_replace(' ', '-', $data['status_karyawan']));
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= $data['nama_karyawan'] ?></strong>
                            <?php if($data['tanggal_resign']): ?>
                                <br><small class="text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Resign: <?= date('d/m/Y', strtotime($data['tanggal_resign'])) ?>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td><?= $data['nama_jabatan'] ?></td>
                        <td>
                            <span class="status-badge status-<?= $status_class ?>">
                                <?= $data['status_karyawan'] ?>
                            </span>
                        </td>
                        <td>Rp <?= number_format($data['gaji_pokok'],0,',','.') ?></td>
                        <td>Rp <?= number_format($data['tunjangan'],0,',','.') ?></td>
                        <td>
                            <strong>Rp <?= number_format($total_gaji,0,',','.') ?></strong>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $data['id_karyawan'] ?>" 
                               class="btn btn-edit btn-action btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?= $data['id_karyawan'] ?>"
                               class="btn btn-delete btn-action btn-sm"
                               onclick="return confirm('Yakin hapus data karyawan <?= addslashes($data['nama_karyawan']) ?>?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                <?php if($no == 1): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x mb-3"></i><br>
                            Belum ada data karyawan. 
                            <a href="tambah.php" class="text-primary">Tambahkan karyawan pertama</a>
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

     
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Menampilkan <strong><?= $no-1 ?></strong> karyawan
            </div>
            <div>
                
            </div>
        </div>

    </div>
</div>

<script>

document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#karyawanTable tbody tr');
    
    rows.forEach(row => {
        const nama = row.cells[1].textContent.toLowerCase();
        row.style.display = nama.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('filterJabatan').addEventListener('change', function() {
    filterTable();
});

document.getElementById('filterStatus').addEventListener('change', function() {
    filterTable();
});

function filterTable() {
    const jabatanFilter = document.getElementById('filterJabatan').value;
    const statusFilter = document.getElementById('filterStatus').value;
    const rows = document.querySelectorAll('#karyawanTable tbody tr');
    
    rows.forEach(row => {
        if (row.cells[0].textContent === 'No') return; // Skip header
        
        const jabatan = row.cells[2].textContent;
        const statusText = row.cells[3].querySelector('.status-badge').textContent;
        const jabatanId = row.cells[2].getAttribute('data-jabatan-id') || '';
        
        const jabatanMatch = !jabatanFilter || jabatanId === jabatanFilter;
        const statusMatch = !statusFilter || statusText === statusFilter;
        
        row.style.display = (jabatanMatch && statusMatch) ? '' : 'none';
    });
}
</script>

</body>
</html>