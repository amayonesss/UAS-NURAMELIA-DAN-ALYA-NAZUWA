<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../login.php");
    exit;
}
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Gaji</title>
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
            border-left: 4px solid #36b9cc;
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
            display: none;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: #555;
        }

        .info-value {
            font-weight: 600;
            color: #4e73df;
        }

        .preview-box {
            background: #f0f7ff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border: 2px dashed #4e73df;
            display: none;
        }

        .calculation-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .calculation-row:last-child {
            border-bottom: none;
        }

        .total-row {
            font-size: 1.2rem;
            font-weight: bold;
            color: #1cc88a;
            padding-top: 15px;
            border-top: 2px solid #4e73df;
        }

        .rupiah-input {
            position: relative;
        }

        .rupiah-input::before {
            content: 'Rp';
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-weight: 600;
            z-index: 10;
        }

        .rupiah-input input {
            padding-left: 40px;
        }

        .highlight {
            background-color: rgba(28, 200, 138, 0.1);
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: 600;
        }

        .month-selector {
            display: flex;
            gap: 10px;
        }

        .month-selector select {
            flex: 1;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-lunas {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-belum {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .alert-custom {
            border-radius: 10px;
            border-left: 4px solid;
        }

        .alert-info {
            border-color: #36b9cc;
            background-color: #e8f4f8;
        }

        .alert-warning {
            border-color: #f6c23e;
            background-color: #fef6e6;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card main-card">

        <div class="header-section">
            <div class="d-flex justify-content-between align-items-center">
                <h4>
                    <i class="fas fa-calculator me-2"></i>Hitung Gaji Karyawan
                </h4>
                <a href="gaji.php" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="card-body">
            
            <div class="alert alert-info alert-custom mb-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Informasi:</strong> Sistem akan otomatis mengambil data gaji pokok dan tunjangan dari jabatan karyawan yang dipilih.
            </div>

            <form method="POST" id="gajiForm">
                
              
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-user me-2"></i>Pilih Karyawan
                    </h6>
                    <div class="mb-3">
                        <label class="form-label required">Nama Karyawan</label>
                        <select name="id_karyawan" id="id_karyawan" class="form-select" required onchange="getKaryawanData()">
                            <option value="">-- Pilih Karyawan --</option>
                            <?php
                            $karyawan = mysqli_query($koneksi,
                                "SELECT karyawan.*, jabatan.nama_jabatan
                                 FROM karyawan
                                 JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
                                 ORDER BY karyawan.nama_karyawan ASC"
                            );
                            while ($k = mysqli_fetch_array($karyawan)) {
                                echo "<option value='{$k['id_karyawan']}' 
                                        data-jabatan='{$k['nama_jabatan']}'
                                        data-status='{$k['status_karyawan']}'>
                                        {$k['nama_karyawan']} - {$k['nama_jabatan']}
                                      </option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    
                    <div id="karyawanInfo" class="info-box">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-info-circle me-2"></i>Informasi Karyawan
                        </h6>
                        <div class="info-item">
                            <span class="info-label">Jabatan:</span>
                            <span class="info-value" id="infoJabatan">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value" id="infoStatus">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Gaji Pokok:</span>
                            <span class="info-value" id="infoGajiPokok">-</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tunjangan:</span>
                            <span class="info-value" id="infoTunjangan">-</span>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-calendar-alt me-2"></i>Periode Gaji
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Bulan</label>
                            <select name="bulan" class="form-select" required>
                                <option value="">-- Pilih Bulan --</option>
                                <?php
                                $bulanList = [
                                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                                ];
                                $currentMonth = date('F');
                                foreach ($bulanList as $bulan) {
                                    $selected = ($bulan === $currentMonth) ? 'selected' : '';
                                    echo "<option value='$bulan' $selected>$bulan</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tahun</label>
                            <select name="tahun" class="form-select" required>
                                <option value="">-- Pilih Tahun --</option>
                                <?php
                                $currentYear = date('Y');
                                for ($i = $currentYear; $i >= $currentYear - 5; $i--) {
                                    $selected = ($i == $currentYear) ? 'selected' : '';
                                    echo "<option value='$i' $selected>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Tanggal Pembayaran</label>
                        <input type="date" name="tanggal" class="form-control" 
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-minus-circle me-2"></i>Potongan Gaji
                    </h6>
                    <div class="mb-3">
                        <label class="form-label">Potongan (opsional)</label>
                        <div class="rupiah-input">
                            <input type="text" id="potongan_rp" class="form-control" 
                                   placeholder="0" oninput="updatePreview()">
                            <input type="hidden" name="potongan" id="potongan" value="0">
                        </div>
                        <small class="text-muted">Masukkan jumlah potongan jika ada (contoh: 500000 untuk Rp 500.000)</small>
                    </div>
                    
                   
                    <div id="previewBox" class="preview-box">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-chart-bar me-2"></i>Preview Perhitungan
                        </h6>
                        <div class="calculation-row">
                            <span>Gaji Pokok:</span>
                            <span id="previewGajiPokok">Rp 0</span>
                        </div>
                        <div class="calculation-row">
                            <span>Tunjangan:</span>
                            <span id="previewTunjangan" class="text-success">+ Rp 0</span>
                        </div>
                        <div class="calculation-row">
                            <span>Subtotal:</span>
                            <span id="previewSubtotal">Rp 0</span>
                        </div>
                        <div class="calculation-row">
                            <span>Potongan:</span>
                            <span id="previewPotongan" class="text-danger">- Rp 0</span>
                        </div>
                        <div class="calculation-row total-row">
                            <span>Total Gaji Bersih:</span>
                            <span id="previewTotalGaji">Rp 0</span>
                        </div>
                    </div>
                </div>

                
                <div class="form-section">
                    <h6 class="section-title">
                        <i class="fas fa-check-circle me-2"></i>Status Pembayaran
                    </h6>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_bayar" class="form-select" required>
                            <option value="Lunas" selected>Lunas</option>
                            <option value="Belum">Belum</option>
                        </select>
                        <small class="text-muted">Pilih "Lunas" jika gaji sudah dibayarkan</small>
                    </div>
                </div>

               
                <div class="d-flex justify-content-between mt-4">
                    <button type="reset" class="btn btn-cancel">
                        <i class="fas fa-redo me-1"></i> Reset Form
                    </button>
                    <div>
                        <a href="gaji.php" class="btn btn-cancel me-2">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" name="simpan" class="btn btn-save">
                            <i class="fas fa-save me-1"></i> Hitung & Simpan
                        </button>
                    </div>
                </div>
            </form>

            <?php
            if (isset($_POST['simpan'])) {
                $id_karyawan = mysqli_real_escape_string($koneksi, $_POST['id_karyawan']);
                $potongan = mysqli_real_escape_string($koneksi, $_POST['potongan']);
                $bulan = mysqli_real_escape_string($koneksi, $_POST['bulan']);
                $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun']);
                $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
                $status_bayar = mysqli_real_escape_string($koneksi, $_POST['status_bayar']);

               
                $query = mysqli_query($koneksi,
                    "SELECT jabatan.gaji_pokok, jabatan.tunjangan
                     FROM karyawan
                     JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
                     WHERE karyawan.id_karyawan='$id_karyawan'"
                );

                if(mysqli_num_rows($query) > 0) {
                    $data = mysqli_fetch_array($query);
                    $gaji_pokok = $data['gaji_pokok'];
                    $tunjangan = $data['tunjangan'];
                    $total_gaji = $gaji_pokok + $tunjangan - $potongan;

                    
                    $insertQuery = "INSERT INTO gaji 
                        (id_karyawan, gaji_pokok, tunjangan, potongan, total_gaji, tanggal, bulan, tahun, status_bayar) 
                        VALUES 
                        ('$id_karyawan', '$gaji_pokok', '$tunjangan', '$potongan', '$total_gaji', '$tanggal', '$bulan', '$tahun', '$status_bayar')";

                    if(mysqli_query($koneksi, $insertQuery)) {
                        echo "<script>
                                alert('Data gaji berhasil disimpan!');
                                window.location.href = 'gaji.php';
                              </script>";
                    } else {
                        echo "<script>
                                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                              </script>";
                    }
                } else {
                    echo "<script>
                            alert('Data karyawan tidak ditemukan!');
                          </script>";
                }
            }
            ?>

        </div>
    </div>
</div>

<script>

async function getKaryawanData() {
    const select = document.getElementById('id_karyawan');
    const karyawanId = select.value;
    const karyawanInfo = document.getElementById('karyawanInfo');
    
    if (karyawanId) {
        
        const selectedOption = select.options[select.selectedIndex];
        const jabatan = selectedOption.getAttribute('data-jabatan');
        const status = selectedOption.getAttribute('data-status');
        
        
        document.getElementById('infoJabatan').textContent = jabatan;
        document.getElementById('infoStatus').textContent = status;
        karyawanInfo.style.display = 'block';
        
        
        try {
            const response = await fetch('../ajax/get_gaji_karyawan.php?id=' + karyawanId);
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('infoGajiPokok').textContent = formatRupiah(data.gaji_pokok);
                document.getElementById('infoTunjangan').textContent = formatRupiah(data.tunjangan);
                
               
                document.getElementById('previewGajiPokok').textContent = formatRupiah(data.gaji_pokok);
                document.getElementById('previewTunjangan').textContent = '+ ' + formatRupiah(data.tunjangan);
                document.getElementById('previewSubtotal').textContent = formatRupiah(data.gaji_pokok + data.tunjangan);
                
                
                document.getElementById('gajiForm').dataset.gajiPokok = data.gaji_pokok;
                document.getElementById('gajiForm').dataset.tunjangan = data.tunjangan;
                
                updatePreview();
                document.getElementById('previewBox').style.display = 'block';
            }
        } catch (error) {
            console.error('Error:', error);
        }
    } else {
        karyawanInfo.style.display = 'none';
        document.getElementById('previewBox').style.display = 'none';
    }
}


function updatePreview() {
    const form = document.getElementById('gajiForm');
    const gajiPokok = parseFloat(form.dataset.gajiPokok) || 0;
    const tunjangan = parseFloat(form.dataset.tunjangan) || 0;
    
    
    const potonganInput = document.getElementById('potongan');
    const potongan = parseFloat(potonganInput.value) || 0;
    
   
    const subtotal = gajiPokok + tunjangan;
    const total = subtotal - potongan;
    
   
    document.getElementById('previewPotongan').textContent = '- ' + formatRupiah(potongan);
    document.getElementById('previewTotalGaji').textContent = formatRupiah(total);
}


function formatRupiah(angka) {
    if (!angka) return 'Rp 0';
    
    const number_string = angka.toString().replace(/[^,\d]/g, '');
    const split = number_string.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        const separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + (rupiah ? rupiah : '0');
}


document.getElementById('potongan_rp').addEventListener('input', function(e) {
    let value = this.value.replace(/\D/g, '');
    document.getElementById('potongan').value = value;
    this.value = formatRupiah(value);
    updatePreview();
});


document.getElementById('gajiForm').addEventListener('submit', function(e) {
    const karyawan = document.getElementById('id_karyawan').value;
    const bulan = document.querySelector('select[name="bulan"]').value;
    const tahun = document.querySelector('select[name="tahun"]').value;
    const tanggal = document.querySelector('input[name="tanggal"]').value;
    
    if (!karyawan || !bulan || !tahun || !tanggal) {
        e.preventDefault();
        alert('Harap lengkapi semua field yang wajib diisi!');
        return false;
    }
    
    const potongan = parseFloat(document.getElementById('potongan').value) || 0;
    const gajiPokok = parseFloat(document.getElementById('gajiForm').dataset.gajiPokok) || 0;
    const tunjangan = parseFloat(document.getElementById('gajiForm').dataset.tunjangan) || 0;
    
    if (potongan > (gajiPokok + tunjangan)) {
        e.preventDefault();
        alert('Potongan tidak boleh lebih besar dari total gaji!');
        return false;
    }
    
    return true;
});


document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    const tanggalInput = document.querySelector('input[name="tanggal"]');
    tanggalInput.min = today.toISOString().split('T')[0];
    tanggalInput.value = tomorrow.toISOString().split('T')[0];
});
</script>

<?php

$ajaxFile = '../ajax/get_gaji_karyawan.php';
if (!file_exists(dirname($ajaxFile))) {
    mkdir(dirname($ajaxFile), 0777, true);
}

$ajaxContent = '<?php
include "../koneksi.php";

if (isset($_GET[\'id\'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET[\'id\']);
    
    $query = mysqli_query($koneksi,
        "SELECT jabatan.gaji_pokok, jabatan.tunjangan
         FROM karyawan
         JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
         WHERE karyawan.id_karyawan=\'$id\'"
    );
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        echo json_encode([
            \'success\' => true,
            \'gaji_pokok\' => $data[\'gaji_pokok\'],
            \'tunjangan\' => $data[\'tunjangan\']
        ]);
    } else {
        echo json_encode([
            \'success\' => false,
            \'message\' => \'Data tidak ditemukan\'
        ]);
    }
}
?>';

file_put_contents($ajaxFile, $ajaxContent);
?>

</body>
</html>