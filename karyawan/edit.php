<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
}
include '../koneksi.php';


$id = $_GET['id'];


$karyawan = mysqli_query($koneksi,
    "SELECT karyawan.*, 
            jabatan.nama_jabatan,
            jabatan.gaji_pokok,
            jabatan.tunjangan
     FROM karyawan
     JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
     WHERE karyawan.id_karyawan='$id'"
);
$data = mysqli_fetch_array($karyawan);


$jabatanQuery = mysqli_query($koneksi, "SELECT * FROM jabatan ORDER BY nama_jabatan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Karyawan</title>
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
            margin-top: 50px;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #f6c23e, #dda20a);
            border-radius: 18px 18px 0 0;
            padding: 20px 30px;
        }

        .card-header-custom h4 {
            margin: 0;
            font-weight: 700;
            color: white;
        }

        .btn-update {
            background: linear-gradient(135deg, #1cc88a, #17a673);
            color: white;
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-update:hover {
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
            border-left: 4px solid #f6c23e;
        }

        .section-title {
            color: #4e73df;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .info-box {
            background: #e8f5e9;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #1cc88a;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .info-label {
            font-weight: 500;
            color: #555;
        }

        .info-value {
            font-weight: 600;
            color: #4e73df;
        }

        .current-info {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-tetap {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-kontrak {
            background-color: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card main-card">

        <div class="card-header-custom">
            <div class="d-flex justify-content-between align-items-center">
                <h4>
                    <i class="fas fa-user-edit me-2"></i>Edit Data Karyawan
                </h4>
                <a href="karyawan.php" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="info-box">
                <h6 class="section-title mb-3">
                    <i class="fas fa-info-circle me-2"></i>Data Saat Ini
                </h6>
                <div class="info-item">
                    <span class="info-label">Nama:</span>
                    <span class="info-value"><?= $data['nama_karyawan'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Jabatan:</span>
                    <span class="info-value"><?= $data['nama_jabatan'] ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $data['status_karyawan'])) ?>">
                        <?= $data['status_karyawan'] ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Gaji Pokok:</span>
                    <span class="info-value">Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tunjangan:</span>
                    <span class="info-value">Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?></span>
                </div>
            </div>


            <form method="POST" id="editForm">
                

                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-id-card me-2"></i>Data Pribadi
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Nama Karyawan</label>
                            <input type="text" name="nama_karyawan" class="form-control" 
                                   value="<?= htmlspecialchars($data['nama_karyawan']) ?>"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Status Karyawan</label>
                            <select name="status_karyawan" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Tetap" <?= $data['status_karyawan'] == 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                                <option value="Kontrak" <?= $data['status_karyawan'] == 'Kontrak' ? 'selected' : '' ?>>Kontrak</option>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" 
                                   value="<?= $data['tanggal_masuk'] ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Resign</label>
                            <input type="date" name="tanggal_resign" class="form-control"
                                   value="<?= $data['tanggal_resign'] ?>">
                            <small class="text-muted">Kosongkan jika masih aktif</small>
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
                            <select name="id_jabatan" id="id_jabatan" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php
                                while ($j = mysqli_fetch_array($jabatanQuery)) {
                                    $gaji_pokok = number_format($j['gaji_pokok'], 0, ',', '.');
                                    $tunjangan = number_format($j['tunjangan'], 0, ',', '.');
                                    $total = $j['gaji_pokok'] + $j['tunjangan'];
                                    $total_formatted = number_format($total, 0, ',', '.');
                                    
                                    $selected = ($j['id_jabatan'] == $data['id_jabatan']) ? 'selected' : '';
                                    echo "<option value='$j[id_jabatan]' $selected
                                            data-gaji='$j[gaji_pokok]' 
                                            data-tunjangan='$j[tunjangan]'>
                                            $j[nama_jabatan] (Gaji: Rp $total_formatted)
                                          </option>";
                                }

                                mysqli_data_seek($jabatanQuery, 0);
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gaji Saat Ini</label>
                            <div class="form-control bg-light">
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Pokok:</small><br>
                                        <strong>Rp <?= number_format($data['gaji_pokok'], 0, ',', '.') ?></strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Tunjangan:</small><br>
                                        <strong>Rp <?= number_format($data['tunjangan'], 0, ',', '.') ?></strong>
                                    </div>
                                </div>
                            </div>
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
                                  placeholder="Alamat lengkap"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" 
                                   value="<?= htmlspecialchars($data['telepon'] ?? '') ?>"
                                   placeholder="0812-3456-7890">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= htmlspecialchars($data['email'] ?? '') ?>"
                                   placeholder="nama@contoh.com">
                        </div>
                    </div>
                </div>


                <div class="d-flex justify-content-between mt-4">
                    <button type="reset" class="btn btn-cancel">
                        <i class="fas fa-redo me-1"></i> Reset Perubahan
                    </button>
                    <div>
                        <a href="karyawan.php" class="btn btn-cancel me-2">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" name="update" class="btn btn-update">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

            <?php
            if (isset($_POST['update'])) {

                $nama_karyawan = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
                $id_jabatan = mysqli_real_escape_string($koneksi, $_POST['id_jabatan']);
                $status_karyawan = mysqli_real_escape_string($koneksi, $_POST['status_karyawan']);
                $tanggal_masuk = mysqli_real_escape_string($koneksi, $_POST['tanggal_masuk']);
                $tanggal_resign = !empty($_POST['tanggal_resign']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['tanggal_resign']) . "'" : "NULL";
                $alamat = isset($_POST['alamat']) ? mysqli_real_escape_string($koneksi, $_POST['alamat']) : '';
                $telepon = isset($_POST['telepon']) ? mysqli_real_escape_string($koneksi, $_POST['telepon']) : '';
                $email = isset($_POST['email']) ? mysqli_real_escape_string($koneksi, $_POST['email']) : '';
                

                $query = "UPDATE karyawan SET
                    nama_karyawan = '$nama_karyawan',
                    id_jabatan = '$id_jabatan',
                    status_karyawan = '$status_karyawan',
                    tanggal_masuk = '$tanggal_masuk',
                    tanggal_resign = $tanggal_resign,
                    alamat = '$alamat',
                    telepon = '$telepon',
                    email = '$email'
                    WHERE id_karyawan = '$id'";

                if(mysqli_query($koneksi, $query)) {
                    echo "<script>
                            alert('Data karyawan berhasil diperbarui!');
                            window.location.href = 'karyawan.php';
                          </script>";
                } else {
                    echo "<script>
                            alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');
                          </script>";
                }
            }
            ?>

        </div>
    </div>
</div>

<script>

document.getElementById('editForm').addEventListener('submit', function(e) {
    const nama = document.querySelector('input[name="nama_karyawan"]').value;
    const jabatan = document.querySelector('select[name="id_jabatan"]').value;
    const status = document.querySelector('select[name="status_karyawan"]').value;
    
    if (!nama || !jabatan || !status) {
        e.preventDefault();
        alert('Harap lengkapi semua field yang wajib diisi!');
        return false;
    }
    

    const confirmed = confirm('Apakah Anda yakin ingin memperbarui data karyawan ini?');
    if (!confirmed) {
        e.preventDefault();
        return false;
    }
    
    return true;
});


document.addEventListener('DOMContentLoaded', function() {

    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            const today = new Date().toISOString().split('T')[0];
            if (input.name === 'tanggal_masuk') {
                input.value = today;
            }
        }
    });
  
    const resignInput = document.querySelector('input[name="tanggal_resign"]');
    if (resignInput && resignInput.value) {
        const resignDate = new Date(resignInput.value);
        const today = new Date();
        if (resignDate < today) {
            alert('⚠️ Karyawan ini sudah resign!');
        }
    }
});
</script>

</body>
</html>