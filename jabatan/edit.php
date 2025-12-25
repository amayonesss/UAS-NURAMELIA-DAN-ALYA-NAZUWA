<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM jabatan WHERE id_jabatan='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_jabatan'];
    $gapok = $_POST['gaji_pokok'];
    $tunjangan = $_POST['tunjangan'];

    mysqli_query($koneksi, "
        UPDATE jabatan SET 
            nama_jabatan='$nama',
            gaji_pokok='$gapok',
            tunjangan='$tunjangan'
        WHERE id_jabatan='$id'
    ");

    header("location:jabatan.php");
    exit;
}


$queryPrev = mysqli_query($koneksi, "SELECT * FROM jabatan WHERE id_jabatan != '$id' ORDER BY gaji_pokok DESC LIMIT 3");
$perbandinganJabatan = [];
while ($row = mysqli_fetch_assoc($queryPrev)) {
    $perbandinganJabatan[] = $row;
}


$totalSekarang = $data['gaji_pokok'] + $data['tunjangan'];
$tahunanSekarang = $totalSekarang * 12;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jabatan</title>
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

        .main-container {
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            margin-top: 20px;
        }

        .header-section {
            border-bottom: 2px solid #e3e6f0;
            padding-bottom: 20px;
            margin-bottom: 25px;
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

        .info-card {
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.08), rgba(28, 200, 138, 0.08));
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #4e73df;
        }

        .info-card i {
            color: #4e73df;
            font-size: 18px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e3e6f0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }

        .rupiah-input {
            position: relative;
        }

        .rupiah-input::before {
            content: 'Rp';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-weight: 500;
            z-index: 10;
        }

        .rupiah-input input {
            padding-left: 45px !important;
        }

        .form-label {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .btn-custom {
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-save {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            box-shadow: 0 4px 12px rgba(28, 200, 138, 0.2);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(28, 200, 138, 0.3);
            background: linear-gradient(135deg, #17a673, #148a63);
            color: white;
        }

        .btn-back {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .preview-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #e3e6f0;
        }

        .preview-title {
            color: #4e73df;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-label {
            color: #6c757d;
            font-weight: 500;
        }

        .preview-value {
            color: #4e73df;
            font-weight: 600;
        }

        .total-preview {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            text-align: center;
        }

        .sidebar-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-top: 4px solid #4e73df;
            height: 100%;
        }

        .comparison-card {
            border-top-color: #4e73df;
        }

        .statistik-card {
            border-top-color: #1cc88a;
        }

        .tips-card {
            border-top-color: #f6c23e;
        }

        .card-title {
            color: #4e73df;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .statistik-card .card-title {
            color: #1cc88a;
        }

        .tips-card .card-title {
            color: #f6c23e;
        }

        .comparison-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .comparison-item:last-child {
            border-bottom: none;
        }

        .gaji-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .higher-badge {
            background: rgba(231, 74, 59, 0.15);
            color: #e74a3b;
        }

        .lower-badge {
            background: rgba(28, 200, 138, 0.15);
            color: #17a673;
        }

        .equal-badge {
            background: rgba(246, 194, 62, 0.15);
            color: #f6c23e;
        }

        .alert-update {
            background: linear-gradient(135deg, rgba(28, 200, 138, 0.1), white);
            border: 1px solid #1cc88a;
            border-left: 4px solid #1cc88a;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .currency-display {
            font-size: 24px;
            font-weight: 700;
            color: #4e73df;
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.1), rgba(28, 200, 138, 0.1));
            border-radius: 10px;
            margin: 10px 0;
        }

        .gaji-input-group {
            position: relative;
        }

        .gaji-input-group .input-group-text {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            background: #f8f9fa;
            border-right: none;
            z-index: 5;
            padding: 0 15px;
            display: flex;
            align-items: center;
            color: #6c757d;
            font-weight: 500;
        }

        .gaji-input-group .form-control {
            padding-left: 60px;
        }

        .vertical-divider {
            height: 100%;
            width: 1px;
            background: linear-gradient(to bottom, transparent, #e3e6f0, transparent);
        }

        .row-equal-height {
            display: flex;
            flex-wrap: wrap;
        }

        .row-equal-height > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        .sidebar-card .preview-item {
            padding: 10px 0;
        }

        .sidebar-card .preview-label {
            font-size: 13px;
        }

        .sidebar-card .preview-value {
            font-size: 14px;
        }

        .tips-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .tips-list li {
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }

        .tips-list li:last-child {
            border-bottom: none;
        }

        .tips-list i {
            width: 20px;
            color: #1cc88a;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa;
        }

        .current-jabatan {
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.05), transparent);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border: 1px solid rgba(78, 115, 223, 0.2);
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 20px;
            }
            
            .row-equal-height {
                display: block;
            }
            
            .sidebar-card {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="main-container">

        <div class="header-section">
            <h3 class="header-title">
                <i class="fas fa-edit me-2"></i>Edit Data Jabatan
            </h3>
            <div class="info-card">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fas fa-id-badge me-2"></i>
                        <strong>ID Jabatan:</strong> J<?= str_pad($id, 3, '0', STR_PAD_LEFT) ?>
                    </div>
                    <div class="col-md-6">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <strong>Tanggal Edit:</strong> <?= date('d F Y') ?>
                    </div>
                </div>
            </div>
        </div>

    
        <div class="row row-equal-height">

            <div class="col-lg-8">
                
                <div class="alert-update">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Perubahan yang Anda lakukan akan langsung memperbarui data jabatan dan memengaruhi perhitungan gaji.
                </div>

                <form method="POST" id="editForm">
                    
                    <div class="form-section">
                        <h5 class="section-title">
                            <i class="fas fa-briefcase me-2"></i>Data Jabatan
                        </h5>
                        <div class="mb-4">
                            <label class="form-label">
                                Nama Jabatan
                            </label>
                            <input type="text" name="nama_jabatan" 
                                   class="form-control" 
                                   value="<?= htmlspecialchars($data['nama_jabatan']) ?>" 
                                   required
                                   placeholder="Masukkan nama jabatan">
                            <div class="form-text">Contoh: Manager, Staff, Supervisor, dll.</div>
                        </div>
                    </div>

                  
                    <div class="form-section">
                        <h5 class="section-title">
                            <i class="fas fa-money-bill-wave me-2"></i>Detail Gaji
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    Gaji Pokok
                                </label>
                                <div class="gaji-input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="gapok_view" 
                                           class="form-control" 
                                           value="<?= number_format($data['gaji_pokok'], 0, ',', '.') ?>"
                                           onkeyup="formatRupiah(this, 'gapok_real')"
                                           oninput="updatePreview()"
                                           required
                                           placeholder="0">
                                </div>
                                <input type="hidden" name="gaji_pokok" id="gapok_real" value="<?= $data['gaji_pokok'] ?>">
                                <div id="gapok_display" class="currency-display mt-2">
                                    Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    Tunjangan
                                </label>
                                <div class="gaji-input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="tunjangan_view" 
                                           class="form-control" 
                                           value="<?= number_format($data['tunjangan'], 0, ',', '.') ?>"
                                           onkeyup="formatRupiah(this, 'tunjangan_real')"
                                           oninput="updatePreview()"
                                           required
                                           placeholder="0">
                                </div>
                                <input type="hidden" name="tunjangan" id="tunjangan_real" value="<?= $data['tunjangan'] ?>">
                                <div id="tunjangan_display" class="currency-display mt-2">
                                    Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="preview-card">
                        <div class="preview-title">
                            <i class="fas fa-eye me-2"></i> Preview Perubahan
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Total Gaji (Pokok + Tunjangan)</span>
                            <span class="preview-value" id="total_preview">
                                Rp <?= number_format($totalSekarang, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-label">Gaji Per Tahun</span>
                            <span class="preview-value" id="tahunan_preview">
                                Rp <?= number_format($tahunanSekarang, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="total-preview">
                            <div class="small">Setelah perubahan:</div>
                            <div class="h5 mb-0" id="new_total_preview">
                                Rp <?= number_format($totalSekarang, 0, ',', '.') ?> / bulan
                            </div>
                        </div>
                    </div>


                    <div class="d-flex justify-content-between mt-4">
                        <a href="jabatan.php" class="btn btn-custom btn-back">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        
                        <div>
                            <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <button type="submit" name="update" class="btn btn-custom btn-save">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
             
                <div class="sidebar-card comparison-card">
                    <div class="card-title">
                        <i class="fas fa-chart-bar me-2"></i> Perbandingan Gaji
                    </div>
                    

                    <div class="current-jabatan">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($data['nama_jabatan']) ?></strong>
                                <div class="small text-muted">Jabatan ini</div>
                            </div>
                            <div class="text-end">
                                <div class="gaji-badge equal-badge">
                                    Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                 
                    <?php if (!empty($perbandinganJabatan)): ?>
                        <?php foreach ($perbandinganJabatan as $jabatan): 
                            $difference = $data['gaji_pokok'] - $jabatan['gaji_pokok'];
                            $badgeClass = $difference > 0 ? 'higher-badge' : ($difference < 0 ? 'lower-badge' : 'equal-badge');
                            $badgeText = $difference > 0 ? 'Lebih tinggi' : ($difference < 0 ? 'Lebih rendah' : 'Sama');
                        ?>
                        <div class="comparison-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($jabatan['nama_jabatan']) ?></strong>
                                    <div class="small text-muted">Jabatan lain</div>
                                </div>
                                <div class="text-end">
                                    <div class="gaji-badge <?= $badgeClass ?>">
                                        Rp <?= number_format($jabatan['gaji_pokok'], 0, ',', '.') ?>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <?= $badgeText ?> 
                                        <?= $difference != 0 ? 'Rp ' . number_format(abs($difference), 0, ',', '.') : '' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-chart-line text-muted" style="font-size: 48px;"></i>
                            <p class="text-muted mt-2 mb-0">Tidak ada jabatan lain untuk dibandingkan</p>
                        </div>
                    <?php endif; ?>
                </div>


                <div class="sidebar-card statistik-card">
                    <div class="card-title">
                        <i class="fas fa-calculator me-2"></i> Statistik Jabatan
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Gaji Pokok Saat Ini</span>
                        <span class="preview-value">Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Tunjangan Saat Ini</span>
                        <span class="preview-value">Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Total Saat Ini</span>
                        <span class="preview-value">Rp <?= number_format($totalSekarang, 0, ',', '.') ?></span>
                    </div>
                    <div class="preview-item">
                        <span class="preview-label">Tahunan Saat Ini</span>
                        <span class="preview-value">Rp <?= number_format($tahunanSekarang, 0, ',', '.') ?></span>
                    </div>
                </div>


                <div class="sidebar-card tips-card">
                    <div class="card-title">
                        <i class="fas fa-lightbulb me-2"></i> Tips & Saran
                    </div>
                    <ul class="tips-list">
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Pastikan nama jabatan jelas dan mudah dipahami</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Perhatikan struktur gaji dengan jabatan lain</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Update tunjangan sesuai kebijakan perusahaan</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Simpan perubahan jika semua data sudah benar</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function formatRupiah(input, realInputId) {
    let value = input.value.replace(/[^\d]/g, '');
    
 
    let formatted = new Intl.NumberFormat('id-ID').format(value);
    

    input.value = formatted;
    

    document.getElementById(realInputId).value = value;
    
 
    updatePreview();
    

    if (realInputId === 'gapok_real') {
        document.getElementById('gapok_display').textContent = 'Rp ' + formatted;
    } else {
        document.getElementById('tunjangan_display').textContent = 'Rp ' + formatted;
    }
}

function updatePreview() {
    const gapok = parseInt(document.getElementById('gapok_real').value) || 0;
    const tunjangan = parseInt(document.getElementById('tunjangan_real').value) || 0;
    const total = gapok + tunjangan;
    

    const formatter = new Intl.NumberFormat('id-ID');
    

    document.getElementById('total_preview').textContent = 'Rp ' + formatter.format(total);
    document.getElementById('tahunan_preview').textContent = 'Rp ' + formatter.format(total * 12);
    document.getElementById('new_total_preview').textContent = 'Rp ' + formatter.format(total) + ' / bulan';
}

function resetForm() {
    if (confirm('Apakah Anda yakin ingin mengembalikan data ke semula?')) {
        document.getElementById('gapok_view').value = '<?= number_format($data['gaji_pokok'], 0, ',', '.') ?>';
        document.getElementById('gapok_real').value = '<?= $data['gaji_pokok'] ?>';
        document.getElementById('tunjangan_view').value = '<?= number_format($data['tunjangan'], 0, ',', '.') ?>';
        document.getElementById('tunjangan_real').value = '<?= $data['tunjangan'] ?>';
        document.getElementById('gapok_display').textContent = 'Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?>';
        document.getElementById('tunjangan_display').textContent = 'Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?>';
        updatePreview();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
    

    const formElements = document.querySelectorAll('.form-control');
    formElements.forEach((el, index) => {
        el.style.animationDelay = `${index * 0.1}s`;
        el.classList.add('animate__animated', 'animate__fadeIn');
    });
    

    document.getElementById('editForm').addEventListener('submit', function(e) {
        const gapok = parseInt(document.getElementById('gapok_real').value) || 0;
        const tunjangan = parseInt(document.getElementById('tunjangan_real').value) || 0;
        const total = gapok + tunjangan;
        
        if (confirm(`Apakah Anda yakin ingin menyimpan perubahan?\n\nTotal gaji baru: Rp ${total.toLocaleString('id-ID')} per bulan`)) {
            return true;
        } else {
            e.preventDefault();
            return false;
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('input[name="nama_jabatan"]').focus();
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

</body>
</html>