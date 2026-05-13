<?php
$obj = new Level();
$rs  = $obj->index();
?>

<div class="container-fluid" style="max-width: 1000px;">
  <div class="bg-white border rounded-3 p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="mb-0">Level Pendidikan</h5>

      <?php if (isset($_SESSION['MEMBER'])) { ?>
        <a href="index.php?hal=level_form" class="btn btn-secondary btn-sm px-3">
          Tambah
        </a>
      <?php } ?>
    </div>

    <!-- Table -->
    <table class="table mb-0">
      <thead>
        <tr class="text-muted small">
          <th width="5%">No</th>
          <th>Nama Level</th>

          <?php if (isset($_SESSION['MEMBER'])) { ?>
            <th width="20%">Aksi</th>
          <?php } ?>
        </tr>
      </thead>

      <tbody>
        <?php if (!empty($rs)) : ?>
          <?php $no = 1; ?>
          <?php foreach ($rs as $row) : ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>

              <?php if (isset($_SESSION['MEMBER'])) : ?>
                <td>
                  <a href="index.php?hal=level_detail&id=<?= $row['id'] ?>"
                    class="btn btn-light btn-sm">
                    <i class="bi bi-eye"></i>
                  </a>

                  <a href="index.php?hal=level_form&id=<?= $row['id'] ?>"
                    class="btn btn-light btn-sm">
                    <i class="bi bi-pencil"></i>
                  </a>

                  <form method="POST"
                    action="controller/levelController.php"
                    style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                    <button type="submit"
                      name="proses"
                      value="hapus"
                      class="btn btn-light btn-sm"
                      onclick="return confirm('Yakin hapus?')">
                      <i class="bi bi-trash text-danger"></i>
                    </button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="3" class="text-center text-muted py-3">
              Data belum tersedia
            </td>
          </tr>
        <?php endif; ?>
      </tbody>

    </table>
  </div>
</div>