<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5 mx-auto">
    <?php foreach ($queryPasienTrx as $pasien) : ?>
        <form id="formUser" action="<?= base_url() . '/home/updateDiagnosa/' . $pasien->trxId ?>" method="POST" enctype="multipart/form-data">
            <!-- Start Left Form -->
            <div class="col-md mx-5">
                <div class="row">
                    <div class="col pb-1">
                        <span class="h2">Data Terapi & Resep Obat</span>
                    </div>
                    <div class="col text-end pt-3">
                        <span class="h4"><?= date("d-m-Y / h:i:s") ?></span>
                    </div>
                    <hr>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class=" mb-3">
                            <label for="id_share" class="form-label control-label">ID SHARE</label>
                            <input type="text" name="id_share" class="form-control" id="id_share" value="<?= $pasien->id_share; ?>" readonly>
                            <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                            <input type="hidden" name="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                            <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                        </div>
                        <div class=" mb-3">
                            <label for="nama" class="form-label control-label">Nama Pasien</label>
                            <input type="text" name="nama" class="form-control" id="nama" autocomplete="off" value="<?= $pasien->nama; ?>" readonly>
                        </div>
                        <div class=" mb-3">
                            <label for="umur" class="form-label control-label">Usia</label>
                            <input type="text" class="form-control" id="umur" name="umur" value="<?= $pasien->umur; ?>" readonly>
                            <input type="hidden" name="update_at" value="<?= date("Y-m-d H:i:s"); ?>">
                        </div>
                        <div class=" mb-3">
                            <label for="Jk" class="form-label control-label">Jenis Kelamin</label>
                            <input type="text" name="Jk" class="form-control" id="Jk" autocomplete="off" value="<?= $pasien->Jk; ?>" readonly>
                        </div>
                        <div class=" mb-3">
                            <label for="tensi_drh" class="form-label control-label">Tensi Darah</label>
                            <input type="text" name="tensi_drh" class="form-control" id="tensi_drh" autocomplete="off" value="<?= $pasien->tensi_drh; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="terapi" class="form-label control-label">Terapi</label>
                            <textarea name="terapi" class="form-control" id="terapi" rows="3" placeholder="Masukan Terapi"></textarea>
                        </div>
                        <div class="mb-3">
                            <div id="multiple-diagnosa" class="border px-1 py-1">
                                <div class="row mb-1">
                                    <div class="col">
                                        <label for="Obat" class="form-label control-label">Input Obat</label>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm d-inline" id="tambah-diagnosa" onclick="addInput()"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <input type="text" name="Obat[]" class="form-control mb-3" id="Obat" list="dataDiagnosa" placeholder="Obat 1" autocomplete="off">
                                <datalist id="dataDiagnosa">
                                    <?php foreach ($allObat as $obt) { ?>
                                        <option value="<?= $obt->NamaObt; ?>"></option>
                                    <?php } //query All Data Diagnosa
                                    ?>
                                </datalist>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

</div>
<footer class="d-flex justify-content-end sticky-bottom pt-3 pb-3 pe-0" style="bottom: 0;
            width: 100%;
            left: 0;">
    <div class="container text-end p-0 m-0 pe-5">
        <div class="row p-0 m-0">
            <div class="col"></div>
            <div class="col"></div>
            <div class="col p-0 m-0">

                <a class="btn btn-lg btn-danger fw-bold  my-1 mx-auto" href="<?= base_url('home')  ?>">Tutup</a>
                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUser(event)">Simpan Perubahan</button>
            </div>

        </div>
    </div>
</footer>
</form>
<script>
    var inputCount = 1;
    var diagnosaData = collectDiagnosa();

    function addInput() {
        inputCount++;
        var newInput = '<div class="mb-3"> <input type="text" class="form-control" name="KetDiagnosa[]" id="KetDiagnosa[]"  list="dataDiagnosa" autocomplete="off" placeholder="Obat ' + inputCount + '" ></div>';
        document.getElementById('multiple-diagnosa').insertAdjacentHTML('beforeend', newInput);
    }
</script>
</body>


</html>