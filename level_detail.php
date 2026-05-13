<?php
$id  = $_GET['id'] ?? null;
$obj = new Level();

$row = $id ? $obj->getLevel($id) : null;
?>

<div class="container-fluid" style="max-width: 1000px;">
    <div class="bg-white border rounded-3 p-4">

        <h5 class="mb-4">Detail Level</h5>

        <?php if ($row) { ?>

            <div class="mb-3">
                <span class="text-muted small">ID</span><br>
                <strong><?= $row['id'] ?></strong>
            </div>

            <div class="mb-3">
                <span class="text-muted small">Nama Level</span><br>
                <strong><?= htmlspecialchars($row['nama']) ?></strong>
            </div>

        <?php } else { ?>

            <div class="text-center text-muted">
                Data tidak ditemukan
            </div>

        <?php } ?>

        <div class="mt-4">
            <a href="index.php?hal=level_list" class="btn btn-light px-3">
                Kembali
            </a>
        </div>

    </div>
</div>