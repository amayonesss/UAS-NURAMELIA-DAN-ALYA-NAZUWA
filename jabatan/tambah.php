<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    include '../koneksi.php';

    $nama = $_POST['nama_jabatan'];
    $gapok = $_POST['gaji_pokok'];
    $tunjangan = $_POST['tunjangan'];

    mysqli_query($koneksi,
        "INSERT INTO jabatan VALUES 
        (NULL,'$nama','$gapok','$tunjangan')"
    );

    header("location:jabatan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jabatan Baru</title>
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
            padding: 30px;
            margin-top: 30px;
            transition: all 0.3s ease;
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

        .btn-cancel {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
        }

        .btn-cancel:hover {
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

        .guide-card {
            background: linear-gradient(135deg, rgba(246, 194, 62, 0.08), white);
            border: 1px solid rgba(246, 194, 62, 0.3);
            border-left: 4px solid #f6c23e;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .example-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .example-list li {
            padding: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }

        .example-list i {
            color: #1cc88a;
            width: 18px;
        }

        @media (max-width: 768px) {
            .main-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="main-card">
       
        <div class="header-section">
            <h3 class="header-title">
                <i class="fas fa-plus-circle me-2"></i>Tambah Jabatan Baru
            </h3>
            <div class="info-card">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Isi data jabatan dengan lengkap dan benar
                    </div>
                    <div class="col-md-6">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <strong>Tanggal:</strong> <?= date('d F Y'); ?>
                    </div>
                </div>
            </div>
        </div>

       
        <div class="guide-card">
            <div class="d-flex align-items-start">
                <i class="fas fa-lightbulb text-warning me-3 mt-1" style="font-size: 18px;"></i>
                <div>
                    <strong class="text-dark">Tips:</strong>
                    <ul class="example-list mt-2">
                        <li><i class="fas fa-check-circle me-2"></i> Gunakan nama jabatan yang jelas dan standar</li>
                        <li><i class="fas fa-check-circle me-2"></i> Sesuaikan gaji dengan struktur perusahaan</li>
                        <li><i class="fas fa-check-circle me-2"></i> Perhatikan tunjangan yang sesuai dengan jabatan</li>
                    </ul>
                </div>
            </div>
        </div>

       
        <form method="POST" id="tambahForm">
            
            <div class="form-section">
                <h5 class="section-title">
                    <i class="fas fa-briefcase me-2"></i>Informasi Jabatan
                </h5>
                <div class="mb-4">
                    <label class="form-label">
                        Nama Jabatan
                    </label>
                    <input type="text" name="nama_jabatan" 
                           class="form-control" 
                           required
                           placeholder="Contoh: Manager, Supervisor, Staff IT"
                           oninput="updatePreview()">
                    <div class="form-text mt-2">Contoh nama jabatan yang umum:</div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="badge bg-light text-dark border">Manager</span>
                        <span class="badge bg-light text-dark border">Supervisor</span>
                        <span class="badge bg-light text-dark border">Staff IT</span>
                        <span class="badge bg-light text-dark border">Staff Keuangan</span>
                        <span class="badge bg-light text-dark border">HRD</span>
                        <span class="badge bg-light text-dark border">Admin</span>
                    </div>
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
                            <input type="text" id="gaji_view" 
                                   class="form-control" 
                                   placeholder="0"
                                   required
                                   oninput="formatAndUpdate('gaji_view', 'gaji_real')">
                        </div>
                        <input type="hidden" name="gaji_pokok" id="gaji_real">
                        <div id="gaji_display" class="currency-display mt-2">
                            Rp 0
                        </div>
                        <div class="form-text mt-2">Gaji pokok bulanan sebelum tunjangan</div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Tunjangan
                        </label>
                        <div class="gaji-input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="tunjangan_view" 
                                   class="form-control" 
                                   placeholder="0"
                                   required
                                   oninput="formatAndUpdate('tunjangan_view', 'tunjangan_real')">
                        </div>
                        <input type="hidden" name="tunjangan" id="tunjangan_real">
                        <div id="tunjangan_display" class="currency-display mt-2">
                            Rp 0
                        </div>
                        <div class="form-text mt-2">Tunjangan bulanan tambahan</div>
                    </div>
                </div>
            </div>

            
            <div class="preview-card">
                <div class="preview-title">
                    <i class="fas fa-eye me-2"></i> Preview Jabatan
                </div>
                <div class="preview-item">
                    <span class="preview-label">Nama Jabatan</span>
                    <span class="preview-value" id="preview_nama">-</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Gaji Pokok</span>
                    <span class="preview-value" id="preview_gaji">Rp 0</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Tunjangan</span>
                    <span class="preview-value" id="preview_tunjangan">Rp 0</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Total Gaji</span>
                    <span class="preview-value" id="preview_total">Rp 0</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label">Gaji Tahunan</span>
                    <span class="preview-value" id="preview_tahunan">Rp 0</span>
                </div>
                <div class="total-preview">
                    <div class="small">Total yang akan ditambahkan:</div>
                    <div class="h5 mb-0" id="preview_ringkasan">
                        Rp 0 / bulan
                    </div>
                </div>
            </div>

           
            <div class="d-flex justify-content-between mt-4">
                <a href="jabatan.php" class="btn btn-custom btn-cancel">
                    <i class="fas fa-times me-2"></i> Batal
                </a>
                
                <button type="submit" name="simpan" class="btn btn-custom btn-save">
                    <i class="fas fa-save me-2"></i> Simpan Jabatan Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function formatRupiah(angka) {
    
    return angka.toString().replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatAndUpdate(viewId, realId) {
    const viewInput = document.getElementById(viewId);
    const realInput = document.getElementById(realId);
    const displayId = viewId + '_display';
    
    
    let value = viewInput.value.replace(/[^\d]/g, '');
    
   
    realInput.value = value;
    
    
    if (value) {
        viewInput.value = formatRupiah(value);
        
        
        if (document.getElementById(displayId)) {
            document.getElementById(displayId).textContent = 'Rp ' + formatRupiah(value);
        }
    } else {
        viewInput.value = '';
        if (document.getElementById(displayId)) {
            document.getElementById(displayId).textContent = 'Rp 0';
        }
    }
    
    
    updatePreview();
}

function updatePreview() {
  
    const nama = document.querySelector('input[name="nama_jabatan"]').value || '-';
    const gaji = parseInt(document.getElementById('gaji_real').value) || 0;
    const tunjangan = parseInt(document.getElementById('tunjangan_real').value) || 0;
    const total = gaji + tunjangan;
    const tahunan = total * 12;
    
    
    const formatter = new Intl.NumberFormat('id-ID');
    
   
    document.getElementById('preview_nama').textContent = nama || '-';
    document.getElementById('preview_gaji').textContent = 'Rp ' + formatter.format(gaji);
    document.getElementById('preview_tunjangan').textContent = 'Rp ' + formatter.format(tunjangan);
    document.getElementById('preview_total').textContent = 'Rp ' + formatter.format(total);
    document.getElementById('preview_tahunan').textContent = 'Rp ' + formatter.format(tahunan);
    document.getElementById('preview_ringkasan').textContent = 'Rp ' + formatter.format(total) + ' / bulan';
}


document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
    
    
    document.querySelector('input[name="nama_jabatan"]').focus();
    
    
    document.getElementById('tambahForm').addEventListener('submit', function(e) {
        const nama = document.querySelector('input[name="nama_jabatan"]').value;
        const gaji = parseInt(document.getElementById('gaji_real').value) || 0;
        const tunjangan = parseInt(document.getElementById('tunjangan_real').value) || 0;
        const total = gaji + tunjangan;
        
        if (!nama.trim()) {
            alert('Nama jabatan harus diisi!');
            e.preventDefault();
            return false;
        }
        
        if (total === 0) {
            if (!confirm('Total gaji adalah Rp 0. Apakah Anda yakin ingin melanjutkan?')) {
                e.preventDefault();
                return false;
            }
        } else {
            if (confirm(`Apakah Anda yakin ingin menyimpan jabatan baru?\n\nNama: ${nama}\nTotal Gaji: Rp ${total.toLocaleString('id-ID')} per bulan`)) {
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        }
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const formElements = document.querySelectorAll('.form-control');
    formElements.forEach((el, index) => {
        el.style.animationDelay = `${index * 0.1}s`;
        el.classList.add('animate__animated', 'animate__fadeIn');
    });
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

</body>
</html>