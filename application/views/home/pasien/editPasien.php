<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <form id="formUser" action="<?= base_url() . '/home/updateDataPasien' ?>" method="POST" enctype="multipart/form-data">
        <!-- Start Left Form -->
        <div class="container">
            <div class="col-md mx-5">
                <div>
                    <span class="h2">Edit Data Pasien | </span>
                    <span class="h5"><?= date("d-m-Y | h:i:s") ?></span>
                    <hr>
                </div>
                <?php foreach ($pasienById as $pasien) : ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_share" class="form-label control-label">ID SHARE</label>
                                <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" readonly value="<?= $pasien->id_share; ?>">
                                <input type="hidden" name="idPasien" value="<?= $pasien->idPasien; ?>">
                                <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                            </div>
                            <div class=" mb-3">
                                <label for="nama" class="form-label control-label">Nama</label>
                                <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off" value="<?= $pasien->nama; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="umur" class="form-label control-label">Umur</label>
                                <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= $pasien->umur; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_pria" value="PRIA" <?= $pasien->Jk == 'PRIA' ? 'checked' : ''; ?>>
                                    <label class="form-check-label py-2 px-1" for="Jk_pria">
                                        PRIA
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_wanita" value="WANITA" <?= $pasien->Jk == 'WANITA' ? 'checked' : ''; ?>>
                                    <label class="form-check-label py-2 px-1" for="Jk_wanita">
                                        WANITA
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="posisi" class="form-label control-label">Departemen</label>
                                <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off" value="<?= $pasien->posisi; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="plant" class="form-label control-label">Plant</label>
                                <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off" value="<?= $pasien->plant; ?>">
                            </div>
                            <div class=" mb-3">
                                <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                                <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= $pasien->tglRegis; ?>">
                            </div>
                            <div class=" mb-3">
                                <label for="tensi_drh" class="form-label control-label">Tensi Darah</label>
                                <input type="text" class="form-control" id="tensi_drh" name="tensi_drh" value="<?= $pasien->tensi_drh; ?>">
                            </div>
                            <div class="col">
                                <div class="" style="margin-bottom: 45px;">
                                    <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                    <input type="text" name="petugasKlinik" class="form-control" id="petugasKlinik" value="<?= $login['nama']; ?>" readonly>
                                </div>

                                <div class="float-end py-5">
                                    <a class="btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home' ?>"><i class="fas fa-times"></i> Tutup</a>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)"> <i class='fas fa-plus-circle'> </i> Tambah Data</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
    </form>
</div>
<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>