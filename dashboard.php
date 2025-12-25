<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit;
}

include 'koneksi.php';


$currentMonth = date('m');
$currentYear = date('Y');
$qTotalGaji = mysqli_query($koneksi, "
    SELECT SUM(gaji.total_gaji) AS total_gaji 
    FROM gaji 
    WHERE MONTH(tanggal) = '$currentMonth' 
    AND YEAR(tanggal) = '$currentYear'
");
$totalGajiResult = mysqli_fetch_assoc($qTotalGaji);
$totalGaji = $totalGajiResult['total_gaji'] ? $totalGajiResult['total_gaji'] : 0;


$qResign = mysqli_query($koneksi, "
    SELECT k.*, j.nama_jabatan 
    FROM karyawan k
    LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    WHERE MONTH(tanggal_resign) = '$currentMonth' 
    AND YEAR(tanggal_resign) = '$currentYear'
    ORDER BY tanggal_resign DESC
");

$totalResign = 0;
$karyawanResign = [];
while ($row = mysqli_fetch_assoc($qResign)) {
    $karyawanResign[] = $row;
    $totalResign++;
}


$qPerJabatan = mysqli_query($koneksi, "
    SELECT jabatan.nama_jabatan, COUNT(karyawan.id_karyawan) AS jumlah
    FROM jabatan
    LEFT JOIN karyawan ON karyawan.id_jabatan = jabatan.id_jabatan
    GROUP BY jabatan.id_jabatan
    ORDER BY jumlah DESC
");

$namaJabatan = [];
$jumlahKaryawan = [];


$barChartColors = [];
while ($row = mysqli_fetch_assoc($qPerJabatan)) {
    $namaJabatan[] = $row['nama_jabatan'];
    $jumlahKaryawan[] = $row['jumlah'];
    
    
    $hue = rand(200, 240); 
    $barChartColors[] = "hsl($hue, 70%, 60%)";
}

$trenLabels = [];
$trenData = [];


$lineGradient = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('m', strtotime("-$i months"));
    $year = date('Y', strtotime("-$i months"));
    $monthName = date('M', strtotime("-$i months"));
    
    $qTren = mysqli_query($koneksi, "
        SELECT SUM(total_gaji) AS total 
        FROM gaji 
        WHERE MONTH(tanggal) = '$month' 
        AND YEAR(tanggal) = '$year'
    ");
    $trenResult = mysqli_fetch_assoc($qTren);
    $trenTotal = $trenResult['total'] ? $trenResult['total'] : 0;
    
    $trenLabels[] = $monthName;
    $trenData[] = $trenTotal;
    
    
    $progress = $i / 5;
    $hue = 30 + (120 * $progress); 
    $lineGradient[] = "hsl($hue, 80%, 60%)";
}


$qStatus = mysqli_query($koneksi, "
    SELECT status_karyawan, COUNT(*) AS jumlah
    FROM karyawan
    WHERE status_karyawan IN ('Tetap', 'Kontrak')
    GROUP BY status_karyawan
    ORDER BY FIELD(status_karyawan, 'Tetap', 'Kontrak')
");

$statusLabels = [];
$statusData = [];

$statusColors = [
    '#4ECDC4', 
    '#FFD166', 
];

while ($row = mysqli_fetch_assoc($qStatus)) {
    $statusLabels[] = $row['status_karyawan'];
    $statusData[] = $row['jumlah'];
}


if (!in_array('Tetap', $statusLabels)) {
    $statusLabels[] = 'Tetap';
    $statusData[] = 0;
}

if (!in_array('Kontrak', $statusLabels)) {
    $statusLabels[] = 'Kontrak';
    $statusData[] = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Payroll</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            margin-top: 50px;
        }

        .dashboard-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .menu-card {
            border-radius: 14px;
            padding: 25px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            opacity: 0.95;
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
            color: white;
        }

        .jabatan { background: linear-gradient(135deg, #4e73df, #224abe); }
        .karyawan { background: linear-gradient(135deg, #1cc88a, #17a673); }
        .gaji { background: linear-gradient(135deg, #36b9cc, #2c9faf); }
        .logout { background: linear-gradient(135deg, #e74a3b, #be2617); }

        .chart-card {
            height: 100%;
            border-radius: 12px;
            border: none;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            background: #ffffff;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            font-size: 30px;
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
        
        .gaji-card { 
            border-left-color: #36b9cc;
            background: linear-gradient(to right, rgba(54, 185, 204, 0.05), #ffffff);
        }
        .resign-card { 
            border-left-color: #e74a3b;
            background: linear-gradient(to right, rgba(231, 74, 59, 0.05), #ffffff);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            border-bottom: none;
            border-radius: 12px 12px 0 0;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .modal-body {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .karyawan-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
            transition: all 0.2s ease;
        }
        
        .karyawan-item:hover {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
        }
        
        .karyawan-item:last-child {
            border-bottom: none;
        }
        
        .karyawan-nama {
            font-weight: 600;
            color: #4e73df;
            font-size: 16px;
        }
        
        .karyawan-detail {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .karyawan-detail i {
            width: 20px;
            color: #36b9cc;
        }
        
        .no-data {
            text-align: center;
            color: #6c757d;
            padding: 40px 0;
        }
        
        .no-data i {
            font-size: 48px;
            color: #e3e6f0;
            margin-bottom: 15px;
        }

        .chart-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 12px 15px;
            margin: -15px -15px 15px -15px;
            border-radius: 12px 12px 0 0;
        }

        .chart-header h6 {
            margin: 0;
            font-weight: 600;
            font-size: 1rem;
        }

        .header-title {
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 10px;
        }

        .welcome-text {
            color: #6c757d;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="main-card">

        <div class="text-center mb-4">
            <h2 class="header-title">
                <i class="fas fa-chart-line me-2"></i>Dashboard Payroll
            </h2>
            <p class="welcome-text">
                Selamat datang, <strong class="text-primary"><?= $_SESSION['username']; ?></strong>
            </p>
        </div>

        <div class="row mt-4 g-4">
            <div class="col-md-3">
                <a href="jabatan/jabatan.php" class="menu-card jabatan d-block">
                    <i class="fas fa-briefcase mb-2" style="font-size: 1.5rem;"></i><br>
                    Data Jabatan
                </a>
            </div>
            <div class="col-md-3">
                <a href="karyawan/karyawan.php" class="menu-card karyawan d-block">
                    <i class="fas fa-users mb-2" style="font-size: 1.5rem;"></i><br>
                    Data Karyawan
                </a>
            </div>
            <div class="col-md-3">
                <a href="gaji/gaji.php" class="menu-card gaji d-block">
                    <i class="fas fa-money-bill-wave mb-2" style="font-size: 1.5rem;"></i><br>
                    Data Gaji
                </a>
            </div>
            <div class="col-md-3">
                <a href="logout.php" class="menu-card logout d-block">
                    <i class="fas fa-sign-out-alt mb-2" style="font-size: 1.5rem;"></i><br>
                    Logout
                </a>
            </div>
        </div>

        
        <div class="row mt-4 g-4">
            <div class="col-md-6">
                <div class="stat-card gaji-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-number">Rp <?= number_format($totalGaji, 0, ',', '.') ?></div>
                    <div class="stat-title">Total Gaji Bulan Ini (<?= date('F Y') ?>)</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card resign-card" data-bs-toggle="modal" data-bs-target="#resignModal">
                    <div class="stat-icon">📉</div>
                    <div class="stat-number"><?= $totalResign ?></div>
                    <div class="stat-title">Karyawan Resign Bulan Ini</div>
                </div>
            </div>
        </div>

        
        <div class="row g-4 mt-4">
           
            <div class="col-md-4">
                <div class="card p-0 shadow chart-card">
                    <div class="chart-header text-center">
                        <h6><i class="fas fa-chart-bar me-2"></i>Karyawan per Jabatan</h6>
                    </div>
                    <div class="p-3">
                        <canvas id="barChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card p-0 shadow chart-card">
                    <div class="chart-header text-center">
                        <h6><i class="fas fa-chart-line me-2"></i>Tren Pengeluaran Gaji</h6>
                    </div>
                    <div class="p-3">
                        <canvas id="trenChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card p-0 shadow chart-card">
                    <div class="chart-header text-center">
                        <h6><i class="fas fa-chart-pie me-2"></i>Karyawan Berdasarkan Status</h6>
                    </div>
                    <div class="p-3">
                        <canvas id="statusChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="resignModal" tabindex="-1" aria-labelledby="resignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resignModalLabel">
                    <i class="fas fa-users-slash me-2"></i>Detail Karyawan Resign Bulan Ini
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php if ($totalResign > 0): ?>
                    <?php foreach ($karyawanResign as $karyawan): ?>
                        <div class="karyawan-item">
                            <div class="karyawan-nama">
                                <?= htmlspecialchars($karyawan['nama_karyawan']) ?>
                                <span class="badge bg-danger float-end">Resign</span>
                            </div>
                            <div class="karyawan-detail">
                                <div class="row">
                                    <div class="col-md-6">
                                        <i class="fas fa-briefcase me-2"></i>
                                        <?= htmlspecialchars($karyawan['nama_jabatan']) ?>
                                    </div>
                                    <div class="col-md-6">
                                        <i class="fas fa-calendar-day me-2"></i>
                                        Tanggal Resign: <?= date('d M Y', strtotime($karyawan['tanggal_resign'])) ?>
                                    </div>
                                </div>
                                <?php if (!empty($karyawan['alamat'])): ?>
                                <div class="mt-2">
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    <?= htmlspecialchars($karyawan['alamat']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-smile-beam"></i>
                        <h5>Tidak ada karyawan yang resign bulan ini</h5>
                        <p class="text-muted">Semua karyawan masih aktif bekerja</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="karyawan/karyawan.php?status=resign" class="btn btn-primary">
                    <i class="fas fa-list me-1"></i> Lihat Semua Karyawan Resign
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($namaJabatan) ?>,
        datasets: [{
            label: 'Jumlah Karyawan',
            data: <?= json_encode($jumlahKaryawan) ?>,
            backgroundColor: <?= json_encode($barChartColors) ?>,
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#4e73df',
                borderWidth: 1,
                cornerRadius: 6,
                callbacks: {
                    label: function(context) {
                        return `Karyawan: ${context.raw}`;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    color: '#6c757d',
                    font: {
                        size: 11
                    },
                    stepSize: 1
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6c757d',
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});


new Chart(document.getElementById('trenChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($trenLabels) ?>,
        datasets: [{
            label: 'Total Pengeluaran Gaji',
            data: <?= json_encode($trenData) ?>,
            borderColor: '#FF6B6B',
            backgroundColor: 'rgba(255, 107, 107, 0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointBackgroundColor: <?= json_encode($lineGradient) ?>,
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#FF6B6B',
                borderWidth: 1,
                cornerRadius: 6,
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    color: '#6c757d',
                    callback: function(value) {
                        if(value >= 1000000) {
                            return 'Rp ' + (value/1000000).toFixed(1) + 'Jt';
                        }
                        return 'Rp ' + value.toLocaleString('id-ID');
                    },
                    font: {
                        size: 11
                    }
                }
            },
            x: {
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    color: '#6c757d',
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});


new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($statusLabels) ?>,
        datasets: [{
            data: <?= json_encode($statusData) ?>,
            backgroundColor: <?= json_encode($statusColors) ?>,
            borderColor: '#fff',
            borderWidth: 2,
            hoverOffset: 15,
            hoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    color: '#6c757d',
                    padding: 15,
                    font: {
                        size: 12
                    },
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#4e73df',
                borderWidth: 1,
                cornerRadius: 6,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.raw || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = Math.round((value / total) * 100);
                        return `${label}: ${value} karyawan (${percentage}%)`;
                    }
                }
            }
        }
    }
});


document.addEventListener('DOMContentLoaded', function() {
    <?php if ($totalResign > 0): ?>
    
    <?php endif; ?>
});
</script>

<footer class="text-center text-white py-3">
    © 2025 | UAS Desain & Pemrograman Web
</footer>

</body>
</html>