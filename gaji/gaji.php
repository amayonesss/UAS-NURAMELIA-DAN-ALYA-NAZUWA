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
    <title>Data Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            font-family: 'Segoe UI', sans-serif;
            padding-top: 30px;
            padding-bottom: 30px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
            margin-top: 20px;
        }

        .header-section {
            background: linear-gradient(135deg, #36b9cc, #2c9faf);
            border-radius: 18px 18px 0 0;
            padding: 20px 30px;
            color: white;
        }

        .header-section h4 {
            margin: 0;
            font-weight: 700;
        }

        .card-body {
            padding: 30px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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

        .total-gaji { border-left-color: #4e73df; }
        .rata-gaji { border-left-color: #1cc88a; }
        .max-gaji { border-left-color: #36b9cc; }
        .min-gaji { border-left-color: #f6c23e; }

        .btn-add {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s;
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
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .search-filter {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        table thead {
            background: linear-gradient(135deg, #36b9cc, #2c9faf);
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(54, 185, 204, 0.05);
            transform: scale(1.005);
            transition: all 0.2s ease;
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74a3b, #be2617);
            color: white;
            border: none;
            padding: 5px 15px;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(231, 74, 59, 0.3);
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-lunas {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-belum {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .periode-badge {
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 0.7rem;
            background: #e9ecef;
            color: #495057;
        }

        .gaji-progress {
            height: 6px;
            border-radius: 3px;
            background: #e9ecef;
            overflow: hidden;
            margin-top: 5px;
        }

        .gaji-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #1cc88a, #17a673);
            border-radius: 3px;
        }

        .month-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .month-maret { background-color: #4e73df; }
        .month-februari { background-color: #1cc88a; }
        .month-januari { background-color: #f6c23e; }
        
        .detail-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .detail-modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .close-modal {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close-modal:hover {
            color: #000;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            font-weight: 600;
            color: #4e73df;
        }
        
        .detail-value {
            text-align: right;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card main-card">

        
        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4><i class="fas fa-money-bill-wave me-2"></i>Data Gaji Karyawan</h4>
                    <p class="mb-0">Manajemen dan monitoring penggajian karyawan</p>
                </div>
                <div>
                    <a href="../dashboard.php" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-arrow-left me-1"></i> Dashboard
                    </a>
                    <a href="tambah.php" class="btn btn-add btn-sm">
                        <i class="fas fa-calculator me-1"></i> Hitung Gaji
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            
            <?php
            
            $qTotalGaji = mysqli_query($koneksi, "SELECT SUM(total_gaji) as total FROM gaji");
            $totalGaji = mysqli_fetch_assoc($qTotalGaji)['total'] ?? 0;
            
            $qRataGaji = mysqli_query($koneksi, "SELECT AVG(total_gaji) as rata FROM gaji");
            $rataGaji = mysqli_fetch_assoc($qRataGaji)['rata'] ?? 0;
            
            $qMaxGaji = mysqli_query($koneksi, "SELECT MAX(total_gaji) as max FROM gaji");
            $maxGaji = mysqli_fetch_assoc($qMaxGaji)['max'] ?? 0;
            
            $qMinGaji = mysqli_query($koneksi, "SELECT MIN(total_gaji) as min FROM gaji");
            $minGaji = mysqli_fetch_assoc($qMinGaji)['min'] ?? 0;
            
            $qTotalRecords = mysqli_query($koneksi, "SELECT COUNT(*) as jumlah FROM gaji");
            $totalRecords = mysqli_fetch_assoc($qTotalRecords)['jumlah'];
            
            
            $currentMonth = date('F');
            $currentYear = date('Y');
            $qGajiBulanIni = mysqli_query($koneksi, 
                "SELECT SUM(total_gaji) as total FROM gaji WHERE bulan = '$currentMonth' AND tahun = '$currentYear'"
            );
            $gajiBulanIni = mysqli_fetch_assoc($qGajiBulanIni)['total'] ?? 0;
            ?>
            
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card total-gaji">
                        <div class="stat-icon">💰</div>
                        <div class="stat-number">Rp <?= number_format($totalGaji, 0, ',', '.') ?></div>
                        <div class="stat-title">Total Pengeluaran Gaji</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card rata-gaji">
                        <div class="stat-icon">📊</div>
                        <div class="stat-number">Rp <?= number_format($rataGaji, 0, ',', '.') ?></div>
                        <div class="stat-title">Rata-rata Gaji</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card max-gaji">
                        <div class="stat-icon">📈</div>
                        <div class="stat-number">Rp <?= number_format($maxGaji, 0, ',', '.') ?></div>
                        <div class="stat-title">Gaji Tertinggi</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card min-gaji">
                        <div class="stat-icon">📉</div>
                        <div class="stat-number">Rp <?= number_format($minGaji, 0, ',', '.') ?></div>
                        <div class="stat-title">Gaji Terendah</div>
                    </div>
                </div>
            </div>

            
            <div class="search-filter">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Cari Nama</label>
                            <input type="text" class="form-control" id="searchInput" placeholder="Cari karyawan...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Filter Bulan</label>
                            <select class="form-select" id="filterBulan">
                                <option value="">Semua Bulan</option>
                                <?php
                                $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                $qBulan = mysqli_query($koneksi, "SELECT DISTINCT bulan FROM gaji");
                                $bulanTersedia = [];
                                while ($bulan = mysqli_fetch_array($qBulan)) {
                                    $bulanTersedia[] = $bulan['bulan'];
                                }
                                
                                foreach ($bulanList as $bulan) {
                                    if (in_array($bulan, $bulanTersedia)) {
                                        echo "<option value='$bulan'>$bulan</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Filter Tahun</label>
                            <select class="form-select" id="filterTahun">
                                <option value="">Semua Tahun</option>
                                <?php
                                $qTahun = mysqli_query($koneksi, "SELECT DISTINCT tahun FROM gaji ORDER BY tahun DESC");
                                while ($tahun = mysqli_fetch_array($qTahun)) {
                                    echo "<option value='{$tahun['tahun']}'>{$tahun['tahun']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" id="gajiTable">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Karyawan & Periode</th>
                            <th>Jabatan</th>
                            <th>Komponen Gaji</th>
                            <th>Potongan</th>
                            <th>Total Gaji</th>
                            <th>Status</th>
                            <th class="text-center" width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi,
                        "SELECT gaji.*, 
                                karyawan.nama_karyawan,
                                jabatan.nama_jabatan
                         FROM gaji
                         JOIN karyawan ON gaji.id_karyawan = karyawan.id_karyawan
                         JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
                         ORDER BY gaji.tahun DESC, 
                                  FIELD(gaji.bulan, 'Desember', 'November', 'Oktober', 'September', 'Agustus', 
                                        'Juli', 'Juni', 'Mei', 'April', 'Maret', 'Februari', 'Januari') DESC"
                    );

                    while ($data = mysqli_fetch_array($query)) {
                        $total_gaji = $data['total_gaji'];
                        $gaji_pokok = $data['gaji_pokok'];
                        $tunjangan = $data['tunjangan'];
                        $potongan = $data['potongan'];
                        
                        
                        $total_sebelum_potongan = $gaji_pokok + $tunjangan;
                        $persentase_potongan = $total_sebelum_potongan > 0 ? ($potongan / $total_sebelum_potongan) * 100 : 0;
                        
                        
                        $month_class = 'month-' . strtolower($data['bulan']);
                        
                        $tanggal_formatted = date('d/m/Y', strtotime($data['tanggal']));
                        
                        
                        $data_json = htmlspecialchars(json_encode([
                            'nama' => $data['nama_karyawan'],
                            'jabatan' => $data['nama_jabatan'],
                            'periode' => $data['bulan'] . ' ' . $data['tahun'],
                            'tanggal' => $tanggal_formatted,
                            'gaji_pokok' => number_format($gaji_pokok, 0, ',', '.'),
                            'tunjangan' => number_format($tunjangan, 0, ',', '.'),
                            'potongan' => number_format($potongan, 0, ',', '.'),
                            'total_gaji' => number_format($total_gaji, 0, ',', '.'),
                            'status' => $data['status_bayar']
                        ]));
                    ?>
                        <tr data-bulan="<?= $data['bulan'] ?>" data-tahun="<?= $data['tahun'] ?>"
                            onclick="showDetail(<?= $data_json ?>)"
                            style="cursor: pointer;">
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong><?= $data['nama_karyawan'] ?></strong>
                                    <div class="d-flex align-items-center mt-1">
                                        <span class="month-indicator <?= $month_class ?>"></span>
                                        <span class="periode-badge me-2">
                                            <?= $data['bulan'] ?> <?= $data['tahun'] ?>
                                        </span>
                                        <small class="text-muted"><?= $tanggal_formatted ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= $data['nama_jabatan'] ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Pokok:</small>
                                        <small>Rp <?= number_format($gaji_pokok, 0, ',', '.') ?></small>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Tunjangan:</small>
                                        <small class="text-success">+ Rp <?= number_format($tunjangan, 0, ',', '.') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-danger">
                                        - Rp <?= number_format($potongan, 0, ',', '.') ?>
                                    </span>
                                    <?php if($potongan > 0): ?>
                                    <div class="gaji-progress">
                                        <div class="gaji-progress-bar bg-danger" 
                                             style="width: <?= min($persentase_potongan, 100) ?>%"></div>
                                    </div>
                                    <small class="text-muted">
                                        <?= number_format($persentase_potongan, 1) ?>%
                                    </small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong class="text-success fs-6">
                                        Rp <?= number_format($total_gaji, 0, ',', '.') ?>
                                    </strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge-status <?= $data['status_bayar'] == 'Lunas' ? 'badge-lunas' : 'badge-belum' ?>">
                                    <i class="fas fa-<?= $data['status_bayar'] == 'Lunas' ? 'check-circle' : 'clock' ?> me-1"></i>
                                    <?= $data['status_bayar'] ?>
                                </span>
                            </td>
                            <td class="text-center" onclick="event.stopPropagation();">
                                <a href="hapus.php?id=<?= $data['id_gaji'] ?>"
                                   class="btn btn-delete btn-sm"
                                   onclick="return confirm('Yakin hapus data gaji <?= $data['bulan'] ?> <?= $data['tahun'] ?> untuk <?= addslashes($data['nama_karyawan']) ?>?')"
                                   data-bs-toggle="tooltip" title="Hapus Data">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if($no == 1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-money-bill-wave fa-3x mb-3"></i><br>
                                <h5>Belum ada data gaji</h5>
                                <p class="mb-0">Mulai hitung gaji karyawan dengan menekan tombol "Hitung Gaji"</p>
                            </td>
                        </tr>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

           
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    <i class="fas fa-chart-bar me-1"></i> 
                    Menampilkan <strong><?= $no-1 ?></strong> dari <strong><?= $totalRecords ?></strong> data gaji
                    <?php if($gajiBulanIni > 0): ?>
                    | <i class="fas fa-calendar-alt me-1"></i> 
                    Bulan ini: <strong>Rp <?= number_format($gajiBulanIni, 0, ',', '.') ?></strong>
                    <?php endif; ?>
                </div>
                <div>
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="exportToExcel()">
                        <i class="fas fa-file-excel me-1"></i> Export
                    </button>
                    <button class="btn btn-outline-success btn-sm" onclick="printTable()">
                        <i class="fas fa-print me-1"></i> Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<div id="detailModal" class="detail-modal">
    <div class="detail-modal-content">
        <span class="close-modal" onclick="closeDetail()">&times;</span>
        <h5 class="mb-4 text-center" id="modalTitle">
            <i class="fas fa-file-invoice-dollar me-2"></i>Detail Gaji
        </h5>
        
        <div class="detail-row">
            <span class="detail-label">Nama Karyawan:</span>
            <span class="detail-value" id="detailNama"></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Jabatan:</span>
            <span class="detail-value" id="detailJabatan"></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Periode:</span>
            <span class="detail-value" id="detailPeriode"></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tanggal Pembayaran:</span>
            <span class="detail-value" id="detailTanggal"></span>
        </div>
        
        <hr class="my-3">
        
        <div class="detail-row">
            <span class="detail-label">Gaji Pokok:</span>
            <span class="detail-value">Rp <span id="detailGajiPokok"></span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tunjangan:</span>
            <span class="detail-value text-success">+ Rp <span id="detailTunjangan"></span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Potongan:</span>
            <span class="detail-value text-danger">- Rp <span id="detailPotongan"></span></span>
        </div>
        
        <hr class="my-3">
        
        <div class="detail-row">
            <span class="detail-label"><strong>Total Gaji:</strong></span>
            <span class="detail-value"><strong class="text-success">Rp <span id="detailTotalGaji"></span></strong></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status:</span>
            <span class="detail-value"><span id="detailStatus"></span></span>
        </div>
        
        <div class="text-center mt-4">
            <button class="btn btn-primary" onclick="closeDetail()">
                <i class="fas fa-times me-1"></i> Tutup
            </button>
        </div>
    </div>
</div>

<script>

document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#gajiTable tbody tr');
    
    rows.forEach(row => {
        const nama = row.cells[1].textContent.toLowerCase();
        row.style.display = nama.includes(searchTerm) ? '' : 'none';
    });
});


document.getElementById('filterBulan').addEventListener('change', filterTable);
document.getElementById('filterTahun').addEventListener('change', filterTable);

function filterTable() {
    const bulanFilter = document.getElementById('filterBulan').value;
    const tahunFilter = document.getElementById('filterTahun').value;
    const rows = document.querySelectorAll('#gajiTable tbody tr');
    
    rows.forEach(row => {
        if (row.cells[0].textContent === 'No') return;
        
        const bulan = row.getAttribute('data-bulan');
        const tahun = row.getAttribute('data-tahun');
        
        const bulanMatch = !bulanFilter || bulan === bulanFilter;
        const tahunMatch = !tahunFilter || tahun === tahunFilter;
        
        row.style.display = (bulanMatch && tahunMatch) ? '' : 'none';
    });
}


function showDetail(data) {
    document.getElementById('detailNama').textContent = data.nama;
    document.getElementById('detailJabatan').textContent = data.jabatan;
    document.getElementById('detailPeriode').textContent = data.periode;
    document.getElementById('detailTanggal').textContent = data.tanggal;
    document.getElementById('detailGajiPokok').textContent = data.gaji_pokok;
    document.getElementById('detailTunjangan').textContent = data.tunjangan;
    document.getElementById('detailPotongan').textContent = data.potongan;
    document.getElementById('detailTotalGaji').textContent = data.total_gaji;
    
    let statusHTML = data.status === 'Lunas' 
        ? '<span class="badge-status badge-lunas"><i class="fas fa-check-circle me-1"></i>Lunas</span>'
        : '<span class="badge-status badge-belum"><i class="fas fa-clock me-1"></i>Belum</span>';
    document.getElementById('detailStatus').innerHTML = statusHTML;
    
    document.getElementById('detailModal').style.display = 'block';
}

function closeDetail() {
    document.getElementById('detailModal').style.display = 'none';
}

window.onclick = function(event) {
    const modal = document.getElementById('detailModal');
    if (event.target == modal) {
        closeDetail();
    }
}


function exportToExcel() {
 
    const table = document.getElementById('gajiTable');
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const rowData = [];
        const cells = row.querySelectorAll('td, th');
        
        cells.forEach(cell => {
            let text = cell.textContent.replace(/\s+/g, ' ').trim();
            text = text.replace(/[⏰💰📊📈📉]/g, '');
            rowData.push(`"${text}"`);
        });
        
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', 'data_gaji_' + new Date().toISOString().split('T')[0] + '.csv');
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}


function printTable() {
    const printContent = document.querySelector('.main-card').innerHTML;
    const originalContent = document.body.innerHTML;
    
    document.body.innerHTML = `
        <div class="container mt-4">
            <h3 class="text-center mb-4">Laporan Data Gaji</h3>
            <div class="table-responsive">
                ${document.getElementById('gajiTable').outerHTML}
            </div>
            <div class="mt-4 text-center text-muted">
                Dicetak pada: ${new Date().toLocaleDateString('id-ID')}
            </div>
        </div>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    window.location.reload();
}

document.addEventListener('DOMContentLoaded', function() {
    
    const currentMonth = new Date().toLocaleDateString('id-ID', { month: 'long' });
    const bulanSelect = document.getElementById('filterBulan');
    for (let i = 0; i < bulanSelect.options.length; i++) {
        if (bulanSelect.options[i].value === currentMonth) {
            bulanSelect.selectedIndex = i;
            break;
        }
    }
    filterTable();
});
</script>

</body>
</html>