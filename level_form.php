<?php
$id = $_GET['id'] ?? null;
$obj = new Level();

if ($id) {
    $row = $obj->getLevel($id);
} else {
    $row = [];
}

function val($r, $k)
{
    return isset($r[$k]) ? $r[$k] : '';
}
?>

<div class="container" style="max-width: 1000px;">
    <div class="bg-white border rounded-3 p-3">

        <h5 class="mb-4 text-center">Form Level Pendidikan</h5>

        <form method="POST" action="controller/levelController.php">

            <div class="mb-3">
                <label class="form-label small text-muted">Nama Level</label>
                <input type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Contoh: SD, SMP, SMA"
                    value="<?= val($row, 'nama') ?>"
                    required>
            </div>

            <div class="d-flex justify-content-between mt-4">

                <a href="index.php?hal=level_list"
                    class="btn btn-light px-3">
                    Kembali
                </a>

                <?php if (empty($id)) { ?>
                    <button class="btn btn-secondary px-4"
                        name="proses"
                        value="simpan">
                        Simpan
                    </button>
                <?php } else { ?>
                    <button class="btn btn-dark px-4"
                        name="proses"
                        value="ubah">
                        Update
                    </button>

                    <input type="hidden" name="idx" value="<?= $id ?>">
                <?php } ?>

            </div>

        </form>

    </div>
</div>