<?php
include "../koneksi.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = mysqli_query($koneksi,
        "SELECT jabatan.gaji_pokok, jabatan.tunjangan
         FROM karyawan
         JOIN jabatan ON karyawan.id_jabatan = jabatan.id_jabatan
         WHERE karyawan.id_karyawan='$id'"
    );
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        echo json_encode([
            'success' => true,
            'gaji_pokok' => $data['gaji_pokok'],
            'tunjangan' => $data['tunjangan']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }
}
?>