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
    <title>Tambah Karyawan</title>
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
            margin-top: 60px;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #4e73df, #224abe);
            border-radius: 18px 18px 0 0;
            padding: 20px 30px;
        }

        .card-header-custom h4 {
            margin: 0;
            font-weight: 700;
            color: white;
        }

        .btn-save {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(28, 200, 138, 0.3);
            color: white;
        }

        .btn-cancel {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .form-label {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e3e6f0;
            padding: 10px 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .card-body {
            padding: 30px;
        }

        .required::after {
            content: " *";
            color: #e74a3b;
        }

        .form-section {
            background: #f8f9fc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid #4e73df;
        }

        .section-title {
            color: #4e73df;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .gaji-preview {
            background: #e8f5e9;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #1cc88a;
        }

        .gaji-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .gaji-total {
            font-weight: bold;
            font-size: 1.2rem;
            color: #1cc88a;
            border-top: 2px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card main-card">

        <div class="card-header-custom">
            <div class="d-flex justify-content-between align-items-center">
                <h4>
                    <i class="fas fa-user-plus me-2"></i>Tambah Karyawan Baru
                </h4>
                <a href="karyawan.php" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">
            <!-- FORM -->
            <form method="POST" id="karyawanForm">
                
                <!-- Data Pribadi -->
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-id-card me-2"></i>Data Pribadi
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Karyawan</label>
                            <input type="text" name="nama_karyawan" class="form-control" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Status Karyawan</label>
                            <select name="status_karyawan" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" 
                                   value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Resign</label>
                            <input type="date" name="tanggal_resign" class="form-control">
                            <small class="text-muted">Isi hanya jika karyawan sudah resign</small>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-briefcase me-2"></i>Data Jabatan
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Jabatan</label>
                            <select name="id_jabatan" id="id_jabatan" class="form-select" required 
                                    onchange="updateGajiPreview()">
                                <option value="">-- Pilih Jabatan --</option>
                                <?php
                                $jabatan = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY nama_jabatan");
                                while ($j = mysqli_fetch_array($jabatan)) {
                                    $gaji_pokok = number_format($j['gaji_pokok'], 0, ',', '.');
                                    $tunjangan = number_format($j['tunjangan'], 0, ',', '.');
                                    $total = $j['gaji_pokok'] + $j['tunjangan'];
                                    $total_formatted = number_format($total, 0, ',', '.');
                                    
                                    echo "<option value='$j[id_jabatan]' 
                                            data-gaji='$j[gaji_pokok]' 
                                            data-tunjangan='$j[tunjangan]'>
                                            $j[nama_jabatan] (Gaji: Rp $total_formatted)
                                          </option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    
                    <div id="gajiPreview" class="gaji-preview" style="display: none;">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-money-bill-wave me-2"></i>Preview Gaji
                        </h6>
                        <div class="gaji-item">
                            <span>Gaji Pokok:</span>
                            <span id="previewGajiPokok">Rp 0</span>
                        </div>
                        <div class="gaji-item">
                            <span>Tunjangan:</span>
                            <span id="previewTunjangan">Rp 0</span>
                        </div>
                        <div class="gaji-item gaji-total">
                            <span>Total Gaji:</span>
                            <span id="previewTotalGaji">Rp 0</span>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                    </h6>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" 
                                  placeholder="Alamat lengkap"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" 
                                   placeholder="0812-3456-7890">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="nama@contoh.com">
                        </div>
                    </div>
                </div>

              
                <div class="d-flex justify-content-between mt-4">
                    <button type="reset" class="btn btn-cancel">
                        <i class="fas fa-redo me-1"></i> Reset Form
                    </button>
                    <div>
                        <a href="karyawan.php" class="btn btn-cancel me-2">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" name="simpan" class="btn btn-save">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </div>
            </form>

            <?php
            if (isset($_POST['simpan'])) {
               
                $nama_karyawan = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
                $id_jabatan = mysqli_real_escape_string($koneksi, $_POST['id_jabatan']);
                $status_karyawan = mysqli_real_escape_string($koneksi, $_POST['status_karyawan']);
                $tanggal_masuk = mysqli_real_escape_string($koneksi, $_POST['tanggal_masuk']);
                $tanggal_resign = !empty($_POST['tanggal_resign']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['tanggal_resign']) . "'" : "NULL";
                $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($koneksi, $_POST['alamat']) : '';
                $telepon = isset($_POST['telepon']) ? mysqli_real_escape_string($koneksi, $_POST['telepon']) : '';
                $email = isset($_POST['email']) ? mysqli_real_escape_string($koneksi, $_POST['email']) : '';
                
                
                if(empty($tanggal_masuk)) {
                    $tanggal_masuk = date('Y-m-d');
                }

                
                $query = "INSERT INTO karyawan (
                    nama_karyawan, 
                    id_jabatan, 
                    status_karyawan, 
                    tanggal_masuk, 
                    tanggal_resign, 
                    alamat, 
                    telepon, 
                    email
                ) VALUES (
                    '$nama_karyawan',
                    '$id_jabatan',
                    '$status_karyawan',
                    '$tanggal_masuk',
                    $tanggal_resign,
                    '$alamat',
                    '$telepon',
                    '$email'
                )";

                if(mysqli_query($koneksi, $query)) {
                    echo "<script>
                            alert('Data karyawan berhasil ditambahkan!');
                            window.location.href = 'karyawan.php';
                          </script>";
                } else {
                    echo "<script>
                            alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');
                          </script>";
                }
            }
            ?>

        </div>
    </div>
</div>

<script>
function updateGajiPreview() {
    const select = document.getElementById('id_jabatan');
    const selectedOption = select.options[select.selectedIndex];
    const gajiPreview = document.getElementById('gajiPreview');
    
    if (selectedOption.value) {
        const gajiPokok = parseInt(selectedOption.getAttribute('data-gaji') || 0);
        const tunjangan = parseInt(selectedOption.getAttribute('data-tunjangan') || 0);
        const total = gajiPokok + tunjangan;
        
        
        const formatter = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        });
        
        document.getElementById('previewGajiPokok').textContent = formatter.format(gajiPokok);
        document.getElementById('previewTunjangan').textContent = formatter.format(tunjangan);
        document.getElementById('previewTotalGaji').textContent = formatter.format(total);
        
        gajiPreview.style.display = 'block';
    } else {
        gajiPreview.style.display = 'none';
    }
}

document.getElementById('karyawanForm').addEventListener('submit', function(e) {
    const nama = document.querySelector('input[name="nama_karyawan"]').value;
    const jabatan = document.querySelector('select[name="id_jabatan"]').value;
    const status = document.querySelector('select[name="status_karyawan"]').value;
    
    if (!nama || !jabatan || !status) {
        e.preventDefault();
        alert('Harap lengkapi semua field yang wajib diisi!');
        return false;
    }
    
    return true;
});


document.addEventListener('DOMContentLoaded', function() {
    if (!document.querySelector('input[name="tanggal_masuk"]').value) {
        const today = new Date().toISOString().split('T')[0];
        document.querySelector('input[name="tanggal_masuk"]').value = today;
    }
});
</script>

</body>
</html>