<?php
// ambil data level untuk dropdown
$obj_level = new Level();
$rs_level  = $obj_level->index();

// ambil id (edit)
$id  = $_GET['id'] ?? null;
$obj = new Studies();

if (!empty($id)) {
    $row = $obj->getStudies($id);
} else {
    $row = [];
}

// helper
function val($row, $key)
{
    return isset($row[$key]) ? $row[$key] : '';
}
?>

<div class="container-fluid">

    <h3>Form Data Pendidikan</h3>

    <form method="POST"
        action="controller/studiesController.php"
        enctype="multipart/form-data">

        <!-- Nama Sekolah -->
        <div class="form-floating mb-3">
            <input class="form-control"
                name="nama"
                value="<?= val($row, 'nama') ?>"
                type="text"
                placeholder="Nama Sekolah"
                required>
            <label>Nama Sekolah</label>
        </div>

        <!-- Level -->
        <div class="form-floating mb-3">
            <select class="form-select" name="idlevel" required>
                <option value="">-- Pilih Level --</option>

                <?php foreach ($rs_level as $lvl) {
                    $sel = (val($row, '') == $lvl['id']) ? "selected" : "";
                ?>
                    <option value="<?= $lvl['id'] ?>" <?= $sel ?>>
                        <?= $lvl['nama'] ?>
                    </option>
                <?php } ?>

            </select>
            <label>Level Pendidikan</label>
        </div>

        <!-- Keterangan -->
        <div class="form-floating mb-3">
            <textarea class="form-control"
                name="keterangan"
                style="height: 100px"
                placeholder="Keterangan"><?= val($row, 'keterangan') ?></textarea>
            <label>Keterangan</label>
        </div>

        <!-- Tahun Lulus -->
        <div class="form-floating mb-3">
            <input class="form-control"
                name="tahun_lulus"
                value="<?= val($row, 'tahun_lulus') ?>"
                type="number"
                placeholder="Tahun Lulus"
                required>
            <label>Tahun Lulus</label>
        </div>

        <!-- Foto -->
        <div class="form-floating mb-3">
            <input class="form-control"
                name="foto_sekolah"
                type="file"
                accept="image/*">
            <label>Foto Sekolah (nama file)</label>
        </div>

        <!-- Tombol -->
        <div class="text-center">

            <?php if (empty($id)) { ?>
                <button class="btn btn-secondary"
                    name="proses"
                    value="simpan">
                    Simpan
                </button>
            <?php } else { ?>
                <button class="btn btn-success"
                    name="proses"
                    value="ubah">
                    Ubah
                </button>

                <input type="hidden" name="idx" value="<?= $id ?>">
            <?php } ?>

            <a href="index.php?hal=studies_list"
                class="btn btn-outline-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>