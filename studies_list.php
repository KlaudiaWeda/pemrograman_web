<?php
require_once 'models/Studies.php';

// judul kolom
$ar_judul = ['No', 'Nama Sekolah', 'Level', 'Tahun Lulus', 'Foto'];

// jika login (opsional)
if (isset($_SESSION['MEMBER'])) {
    $ar_judul[] = 'Aksi';
}

// object
$obj = new Studies();
$rs  = $obj->index();
?>

<div class="container-fluid">

    <h3>Data Pendidikan</h3>

    <?php if (isset($_SESSION['MEMBER'])) { ?>
        <a href="index.php?hal=studies_form" class="btn btn-secondary mb-3">
            Tambah
        </a>
    <?php } ?>

    <table class="table table-striped">

        <thead>
            <tr>
                <?php foreach ($ar_judul as $jdl) { ?>
                    <th><?= $jdl ?></th>
                <?php } ?>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;
            foreach ($rs as $row) {
            ?>
                <tr>

                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['level_nama']) ?></td>
                    <td><?= $row['tahun_lulus'] ?></td>

                    <td width="15%">
                        <?php if (!empty($row['foto_sekolah'])) { ?>
                            <img src="images/<?= $row['foto_sekolah'] ?>" width="70%">
                        <?php } else { ?>
                            <img src="images/nophoto.jpg" width="70%">
                        <?php } ?>
                    </td>

                    <?php if (isset($_SESSION['MEMBER'])) { ?>
                        <td>
                            <form method="POST" action="controller/studiesController.php">

                                <!-- DETAIL -->
                                <a href="index.php?hal=studies_detail&id=<?= $row['id'] ?>"
                                    class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- EDIT -->
                                <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- HAPUS -->
                                <button type="submit"
                                    name="proses"
                                    value="hapus"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">
                                    <i class="bi bi-trash"></i>
                                </button>

                                <input type="hidden" name="id" value="<?= $row['id'] ?>">

                            </form>
                        </td>
                    <?php } ?>

                </tr>
            <?php } ?>
        </tbody>

    </table>

</div>