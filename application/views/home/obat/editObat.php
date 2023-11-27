<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <?php foreach ($obatById as $obat) : ?>
        <form id="formUser" action="<?= base_url() . '/home/editObat/' . $obat->IdObt ?>" method="POST" enctype="multipart/form-data">
            <!-- Start Left Form -->
            <div class="container">
                <div class="col-md mx-5">
                    <div class="text-center">
                        <span class="h2">Edit Data Obat </span>
                        <hr>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class=" mb-3">
                                <label for="NamaObt" class="form-label control-label">Nama Obat</label>
                                <input type="text" name="NamaObt" class="form-control" id="NamaObt" autocomplete="off" value="<?= $obat->NamaObt; ?>">
                                <input type="hidden" name="IdObt" value="<?= $obat->IdObt; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="JenisObt" class="form-label control-label">Jenis Obat</label>
                                <div class="mb-3">
                                    <select class="form-select" name="JenisObt">
                                        <option value="">Pilih Jenis Obat</option>
                                        <option value="TABLET" <?= $obat->JenisObt == 'TABLET' ? 'selected' : '' ?>>TABLET</option>
                                        <option value="KAPSUL" <?= $obat->JenisObt == 'KAPSUL' ? 'selected' : '' ?>>KAPSUL</option>
                                        <option value="SIRUP" <?= $obat->JenisObt == 'SIRUP' ? 'selected' : '' ?>>SIRUP</option>
                                        <option value="SUNTIK" <?= $obat->JenisObt == 'SUNTIK' ? 'selected' : '' ?>>SUNTIK</option>
                                        <option value="SALEP" <?= $obat->JenisObt == 'SALEP' ? 'selected' : '' ?>>SALEP</option>
                                        <option value="RACIKAN" <?= $obat->JenisObt == 'RACIKAN' ? 'selected' : '' ?>>RACIKAN</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($obat->KeteranganObt)) : ?>
                                <div class="mb-3">
                                    <label for="KeteranganObt" class="form-label control-label">Keterangan Obat</label>
                                    <input type="text" name="KeteranganObt" class="form-control" id="KeteranganObt" autocomplete="off" value="<?= $obat->KeteranganObt; ?>">
                                </div>
                            <?php endif; ?>
                            <div class=" mb-3">
                                <label for="created_by" class="form-label control-label">Petugas Input Data</label>
                                <input type="text" class="form-control" id="created_by" name="created_by" value="<?= $obat->created_by ?>" readonly>
                            </div>
                            <div class="float-end py-5">
                                <a class="btn btn-danger fw-bold mx-2" href="<?= base_url('home/dataObat')  ?>"><i class="fas fa-times"></i> Tutup</a>
                                <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)">Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
</div>
<?php endforeach; ?>

<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#Exp", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>