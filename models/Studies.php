<?php

class Studies
{
    private $koneksi;

    public function __construct()
    {
        global $dbh;
        $this->koneksi = $dbh;
    }

    // Ambil semua data + join ke level
    public function index()
    {
        $sql = "
            SELECT 
                studies.*, 
                level.nama AS level_nama
            FROM studies
            INNER JOIN level ON level.id = studies.idlevel
            ORDER BY studies.id ASC
        ";

        return $this->koneksi->query($sql);
    }

    // Simpan data
    public function simpan($data)
    {
        $sql = "
            INSERT INTO studies
                (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
            VALUES (?, ?, ?, ?, ?)
        ";

        $ps = $this->koneksi->prepare($sql);
        return $ps->execute($data);
    }

    // Ambil 1 data
    public function getStudies($id)
    {
        $sql = "
            SELECT 
                studies.*, 
                level.nama AS level_nama
            FROM studies
            INNER JOIN level ON level.id = studies.idlevel
            WHERE studies.id = ?
        ";

        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);

        return $ps->fetch(PDO::FETCH_ASSOC);
    }

    // Update data
    public function ubah($data)
    {
        $sql = "
            UPDATE studies
            SET 
                nama = ?,
                idlevel = ?,
                keterangan = ?,
                tahun_lulus = ?,
                foto_sekolah = ?
            WHERE id = ?
        ";

        $ps = $this->koneksi->prepare($sql);
        return $ps->execute($data);
    }

    // Hapus data
    public function hapus($id)
    {
        $sql = "DELETE FROM studies WHERE id = ?";
        $ps = $this->koneksi->prepare($sql);

        return $ps->execute([$id]);
    }

    // Pencarian
    public function cari($keyword)
    {
        $sql = "
            SELECT 
                studies.*, 
                level.nama AS level_nama
            FROM studies
            INNER JOIN level ON level.id = studies.idlevel
            WHERE studies.nama LIKE ?
               OR level.nama LIKE ?
               OR studies.keterangan LIKE ?
        ";

        $ps = $this->koneksi->prepare($sql);

        $like = "%$keyword%";
        $ps->execute([$like, $like, $like]);

        return $ps;
    }
}