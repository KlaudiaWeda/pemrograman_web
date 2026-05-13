<?php
$id    = $_GET['id'] ?? null;
$model = new Studies();

$rs = $id ? $model->getStudies($id) : null;
?>

<div class="container-fluid">

    <?php if ($rs) { ?>

        <div class="card shadow-sm border-0" style="background:#f5f5f5;">

            <div class="row g-0">

                <!-- Foto -->
                <div class="col-md-4 text-center p-3">

                    <?php if (!empty($rs['foto_sekolah'])) { ?>
                        <img src="images/<?= $rs['foto_sekolah'] ?>"
                            class="img-fluid rounded"
                            style="max-height:200px;">
                    <?php } else { ?>
                        <img src="images/nophoto.jpg"
                            class="img-fluid rounded"
                            style="max-height:200px;">
                    <?php } ?>

                </div>

                <!-- Detail -->
                <div class="col-md-8">

                    <div class="card-body">

                        <h5 class="card-title">
                            <?= htmlspecialchars($rs['nama']) ?>
                        </h5>

                        <p class="card-text text-muted">

                            <strong>Level:</strong>
                            <?= htmlspecialchars($rs['level_nama']) ?>
                            <br>

                            <strong>Tahun Lulus:</strong>
                            <?= $rs['tahun_lulus'] ?>
                            <br>

                            <strong>Keterangan:</strong><br>
                            <?= nl2br(htmlspecialchars($rs['keterangan'])) ?>

                        </p>

                        <a href="index.php?hal=studies_list"
                            class="btn btn-secondary btn-sm">
                            Kembali
                        </a>

                    </div>

                </div>

            </div>

        </div>

    <?php } else { ?>

        <div class="alert alert-warning">
            Data tidak ditemukan
        </div>

    <?php } ?>

</div>