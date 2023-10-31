<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <form id="formUser" action="<?= base_url() . '/home/updateDataPasien' ?>" method="POST" enctype="multipart/form-data">
        <!-- Start Left Form -->
        <div class="container">
            <div class="col-md mx-5">
                <div>
                    <span class="h2">Edit Data Pasien | </span>
                    <span class="h5"><?= date("d-m-Y - h:i") ?></span>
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
                                <input type="text" class="form-control" name="Jk" id="JenisKel" value="<?= $pasien->Jk; ?>" readonly>
                            </div>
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
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="consulType" class="form-label control-label">Jenis Konsultasi</label>
                                <select name="consulType" id="consulType" class="form-select">
                                    <option value="">Pilih Jenis Konsultasi</option>
                                    <option value="UNCLASSIFIED" <?= ($pasien->consultationType == 'UNCLASSIFIED') ? 'selected' : ''; ?>>UNCLASSIFIED</option>
                                    <option value="WORK-RELATED" <?= ($pasien->consultationType == 'WORK-RELATED') ? 'selected' : ''; ?>>WORK-RELATED</option>
                                    <option value="NON WORK-RELATED" <?= ($pasien->consultationType == 'NON WORK-RELATED') ? 'selected' : ''; ?>>NON WORK-RELATED</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="incidentType" class="form-label control-label">Jenis Insiden</label>
                                <select name="incidentType" id="incidentType" class="form-select">
                                    <option value="">Pilih Jenis Insiden</option>
                                    <option value="INJURY" <?= ($pasien->incidentType == 'INJURY') ? 'selected' : ''; ?>>INJURY</option>
                                    <option value="ILLNESS" <?= ($pasien->incidentType == 'ILLNESS') ? 'selected' : ''; ?>>ILLNESS</option>
                                    <option value="INDUCTION VISIT" <?= ($pasien->incidentType == 'INDUCTION VISIT') ? 'selected' : ''; ?>>INDUCTION VISIT</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="ketBerobat" class="form-label control-label">Keterangan Berobat</label>
                                <select name="ketBerobat" id="ketBerobat" class="form-select">
                                    <option value="">Pilih Keterangan Berobat</option>
                                    <option value="Karyawan" <?= ($pasien->ketBerobat == 'Karyawan') ? 'selected' : ''; ?>>Karyawan</option>
                                    <option value="Suami" <?= ($pasien->ketBerobat == 'Suami') ? 'selected' : ''; ?>>Suami</option>
                                    <option value="Istri" <?= ($pasien->ketBerobat == 'Istri') ? 'selected' : ''; ?>>Istri</option>
                                    <option value="Anak" <?= ($pasien->ketBerobat == 'Anak') ? 'selected' : ''; ?>>Anak</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="keluhan" class="form-label control-label">Keluhan</label>
                                <input type="text" name="keluhan" class="form-control" id="keluhan" autocomplete="off" value="<?= $pasien->keluhan; ?>">
                            </div>
                            <label for="tensi" class="form-label control-label">Tensi Darah</label>
                            <div class="input-group mb-3">
                                <?php $tensi_drh = explode('/', $pasien->tensi_drh) //explode untuk pemisahan output tensi darah berdasarkan tanda(/)
                                ?>
                                <input type="text" class="form-control" id="tensi" name="tensi" autocomplete="off" aria-label="Tensi" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= $tensi_drh[0]; ?>">
                                <span class="input-group-text">/</span>
                                <input type="text" class="form-control" id="darah" name="darah" autocomplete="off" aria-label="Darah" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= $tensi_drh[1]; ?>">
                            </div>
                            <label for="suhuBdn" class="form-label control-label">Suhu Badan</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="suhuBdn" name="suhuBdn" autocomplete="off" onkeypress="return isNumberOrComma(event)" value="<?= $pasien->suhuBdn; ?>">
                                <span class="input-group-text">°C</span>
                            </div>
                            <label for="gulaDrh" class="form-label control-label">Gula Darah</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="gulaDrh" name="gulaDrh" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= $pasien->gulaDrh; ?>">
                                <span class="input-group-text">mg/dL</span>
                            </div>
                            <div class="col">
                                <div class="">
                                    <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                    <input type="text" name="petugasKlinik" class="form-control" id="petugasKlinik" value="<?= $pasien->created_by; ?>" readonly>
                                </div>
                                <div class="float-end py-5">
                                    <a class="btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home' ?><?= ($login['roleId'] == 'DOKTER') ? '/dashboardDokter' : '/dashboardUser'; ?>"><i class="fas fa-times"></i> Batal</a>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)"> <i class='far fa-save'> </i> Simpan</button>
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