<?php
include_once '../koneksi.php';
include_once '../models/Studies.php';

// tangkap data dari form
$nama        = $_POST['nama'] ?? '';
$idlevel     = $_POST['idlevel'] ?? '';
$keterangan  = $_POST['keterangan'] ?? '';
$tahun_lulus = $_POST['tahun_lulus'] ?? '';
$foto        = '';

// upload foto
if (!empty($_FILES['foto_sekolah']['name'])) {
    $namaFile = $_FILES['foto_sekolah']['name'];
    $tmpFile  = $_FILES['foto_sekolah']['tmp_name'];

    // bikin nama unik biar nggak ketimpa
    $ext  = pathinfo($namaFile, PATHINFO_EXTENSION);
    $foto = uniqid() . '.' . $ext;

    move_uploaded_file($tmpFile, "../images/" . $foto);
}

$tombol = $_POST['proses'] ?? '';

// array data sesuai urutan di model
$data = [
    $nama,
    $idlevel,
    $keterangan,
    $tahun_lulus,
    $foto
];

// inisialisasi object
$obj = new Studies();

// proses tombol
switch ($tombol) {

    case 'simpan':
        $obj->simpan($data);
        break;

    case 'ubah':
        $id = $_POST['idx'] ?? '';

        if (!empty($id)) {
            $data[] = $id; // tambahan untuk WHERE id=?
            $obj->ubah($data);
        }
        break;

    case 'hapus':
        $id = $_POST['id'] ?? '';

        if (!empty($id)) {
            $obj->hapus($id);
        }
        break;

    default:
        break;
}

// redirect ke list studies
header('Location: ../index.php?hal=studies_list');
exit;
