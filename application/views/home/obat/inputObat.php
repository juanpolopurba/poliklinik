<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <form id="formUser" action="<?= base_url() . '/home/tambahDataObat' ?>" method="POST" enctype="multipart/form-data">
        <!-- Start Left Form -->
        <div class="container">
            <div class="col-md mx-5">
                <div class="text-center">
                    <span class="h2">Input Data Obat | </span>
                    <span class="h5"><?= date("d-m-Y | h:i:s") ?></span>
                    <hr>
                </div>
                <div class="row ">
                    <div class="col-md-6">
                        <div class=" mb-3">
                            <label for="NamaObt" class="form-label control-label">Nama Obat</label>
                            <input type="text" name="NamaObt" class="form-control" id="NamaObt" autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="JenisObt" class="form-label control-label">Jenis Obat</label>
                            <div class="mb-3">
                                <select class="form-select" name="JenisObt">
                                    <option value="" aria-readonly="true">Pilih Jenis Obat</option>
                                    <option value="TABLET">TABLET</option>
                                    <option value="KAPSUL">KAPSUL</option>
                                    <option value="SIRUP">SIRUP</option>
                                    <option value="SUNTIK">SUNTIK</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="KeteranganObt" class="form-label control-label">Keterangan Obat</label>
                            <input type="text" name="KeteranganObt" class="form-control" id="KeteranganObt" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Stok" class="form-label control-label">Kuantitas</label>
                            <input type="text" name="Stok" class="form-control" id="Stok" autocomplete="off">
                        </div>
                        <div class=" mb-3">
                            <label for="Exp" class="form-label control-label">Tanggal Kadaluarsa</label>
                            <input type="text" class="form-control" id="Exp" name="Exp">
                        </div>
                        <div class=" mb-3">
                            <label for="created_at" class="form-label control-label">Tanggal Input Data</label>
                            <input type="text" class="form-control" id="created_at" name="created_at" value="<?= date("Y-m-d H:i:s"); ?>" readonly>
                        </div>
                        <div class="col">
                            <div class="" style="margin-bottom: 45px;">
                                <label for="created_by" class="form-label control-label">Petugas Poliklinik</label>
                                <input type="text" name="created_by" class="form-control" id="created_by" value="<?= $login['nama']; ?>" readonly>
                            </div>

                            <div class="float-end py-5">
                                <a class="btn btn-danger fw-bold mx-2" href="<?= base_url('home/dataObat')  ?>"><i class="fas fa-times"></i> Tutup</a>
                                <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)"><i class='fas fa-plus-circle'> </i> Tambah Data</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </form>
</div>
<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#Exp", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>