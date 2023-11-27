<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <?php foreach ($diagnosa as $diag) : ?>
        <form id="formUser" action="<?= base_url() . '/home/updateDataDiagnosa/' . $diag->IdDiagnosa ?>" method="POST" enctype="multipart/form-data">
            <!-- Start Left Form -->
            <div class="container">
                <div class="col">
                    <div>
                        <span class="h2">Edit Data Diagnosa </span>
                        <hr>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class=" mb-3">
                                <label for="KetDiagnosa" class="form-label control-label">Nama Diagnosa</label>
                                <input type="text" name="KetDiagnosa" class="form-control" id="KetDiagnosa" autocomplete="off" value="<?= $diag->KetDiagnosa; ?>">
                                <input type="hidden" name="idDiagnosa" value="<?= $diag->IdDiagnosa; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="kategori" class="form-label control-label">Kategori Diagnosa
                                </label>
                                <select class="form-select form-control" name="kategori" id="kategori">
                                    <option value="">Pilih Kategori Diagnosa</option>
                                    <?php foreach ($kategori as $ktg) : ?>
                                        <option value="<?= $ktg->kategori; ?>" <?= $diag->kategori == $ktg->kategori ? 'selected' : ''; ?>><?= $ktg->kategori; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class=" mb-3">
                                <label for="created_by" class="form-label control-label">Petugas Input Data</label>
                                <input type="text" class="form-control" id="created_by" name="created_by" value="<?= $diag->created_by ?>" readonly>
                            </div>
                            <div class="float-end py-5">
                                <a class="btn btn-danger fw-bold mx-2" href="<?= base_url('home/dataDiagnosa')  ?>"><i class="fas fa-times"></i> Tutup</a>
                                <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)">Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endforeach; ?>
</div>

<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#Exp", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>