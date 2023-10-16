<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container mx-auto">
    <?php foreach ($queryPasienTrx as $pasien) : ?>
        <form id="formUser" action="<?= base_url() . '/home/updateDiagnosa/' . $pasien->trxId ?>" method="POST" enctype="multipart/form-data">
            <!-- Start Left Form -->
            <div class="col-md mx-5">
                <div class="row">
                    <div class="col pb-1">
                        <span class="h2">Data Diagnosa</span>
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
                        <div class="mb-2">
                            <label for="" class="form-label control-label d-block">Keterangan Surat</label>
                            <div class="form-check form-check-inline me-5">
                                <input type="checkbox" name="suratSakit" id="cbSuratSakit" class="form-check-input me-1" value="Y" <?= $pasien->suratSakit == 'Y' ? 'checked' : '' ?>>
                                <label for="cbSuratSakit" class="form-check-label">Surat Sakit</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="suratRujuk" id="cbSuratRujuk" class="form-check-input me-1" value="Y" <?= $pasien->suratRujuk == 'Y' ? 'checked' : '' ?>>
                                <label for="cbSuratRujuk" class="form-check-label">Surat Rujuk</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="keluhan" class="form-label control-label">Keluhan</label>
                            <textarea name="keluhan" class="form-control" id="keluhan" rows="3"><?= $pasien->keluhan; ?></textarea>
                        </div>
                        <div class="mb-2">
                            <div id="multiple-diagnosa" class="border px-2 py-2" style="border-radius: 10px;">
                                <div class="row mb-1">
                                    <div class="col">
                                        <label for="KetDiagnosa" class="form-label control-label">Input Diagnosa</label>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm d-inline" id="tambah-diagnosa" onclick="addInputDiagnosa()"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <div class="mt-3 mb-3 row align-items-center">
                                    <div class="col">
                                        <input type="text" class="form-control" name="KetDiagnosa[]" id="KetDiagnosa1" list="dataDiagnosa" autocomplete="off" placeholder="Masukkan Diagnosa" oninput="selectDiagnosa(this)">
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeInput(this)"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>
                                <datalist id="dataDiagnosa">
                                    <?php foreach ($diagnosa as $diag) { ?>
                                        <option value="<?= $diag->KetDiagnosa; ?>" data-id="<?= $diag->IdDiagnosa; ?>"></option>
                                    <?php } //query All Data Diagnosa
                                    ?>
                                </datalist>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="terapi" class="form-label control-label">Anjuran</label>
                            <textarea name="terapi" class="form-control" id="terapi" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <div id="multiple-obat" class="border px-2 py-2" style="border-radius: 10px;">
                                <div class="row mb-1">
                                    <div class="col">
                                        <label for="KetObat" class="form-label control-label">Input Obat</label>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm d-inline" id="tambah-obat" onclick="addInputObat()"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <div class="row row-cols-4 mb-2">
                                    <div class="col-5">
                                        <label for="Obat" class="form-label control-label">Nama Obat</label>
                                        <input type="text" class="form-control" name="Obat[]" id="Obat1" list="dataObat" autocomplete="off" placeholder="Nama Obat">
                                    </div>
                                    <div class="col-3">
                                        <label for="quantity" class="form-label control-label">Jumlah Obat</label>
                                        <input type="text" name="quantity[]" id="quantity" class="form-control" placeholder="Jumlah">
                                    </div>
                                    <div class="col-3">
                                        <label for="satuan" class="form-label control-label">Anjuran</label>
                                        <input type="text" name="satuan[]" id="satuan" class="form-control" placeholder="Aturan">
                                    </div>
                                    <div class="col-1 d-flex align-items-end mt-auto pb-1">
                                        <button type="button" class="btn btn-sm btn-danger" id="buttonX" onclick="removeInput(this)"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>
                                <datalist id="dataObat">
                                    <?php foreach ($obat as $obt) { ?>
                                        <option value="<?= $obt->NamaObt; ?>" data-id="<?= $obt->IdObt; ?>"></option>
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
<footer class="d-flex justify-content-end pt-3 pb-3 pe-0" style="bottom: 0;
            width: 100%;
            left: 0;">
    <div class="container text-end p-0 m-0 pe-5">
        <div class="row p-0 m-0">
            <div class="col"></div>
            <div class="col"></div>
            <div class="col p-0 m-0"><a class="btn btn-lg btn-danger fw-bold  my-1 mx-auto" href="<?= base_url('home')  ?>">Tutup</a>
                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUser(event)">Simpan Perubahan</button>
            </div>

        </div>
    </div>
</footer>
</form>

<!-- Auto Tambah Box Input Start -->
<script>
    var inputCount = 1;

    function addInputDiagnosa() {
        inputCount++;
        var newInput = '<div class="mt-3 mb-3 row align-items-center"><div class="col"><input type="text" class="form-control" name="KetDiagnosa[]" id="KetDiagnosa' + inputCount + '" list="dataDiagnosa" autocomplete="off" placeholder="Masukkan Diagnosa" oninput="selectDiagnosa(this)"></div><div class="col-auto"><button type="button" class="btn btn-danger btn-sm" onclick="removeInput(this)"><i class="fas fa-times"></i></button></div></div>';
        document.getElementById('multiple-diagnosa').insertAdjacentHTML('beforeend', newInput);
    }

    function addInputObat() {
        inputCount++;
        var newInput = `<div class="row row-cols-4 mb-2">
                                    <div class="col-5">
                                        <label for="Obat" class="form-label control-label">Nama Obat</label>
                                        <input type="text" class="form-control" name="Obat[]" id="Obat` + inputCount + `" list="dataObat" autocomplete="off" placeholder="Nama Obat">
                                    </div>
                                    <div class="col-3">
                                        <label for="quantity" class="form-label control-label">Jumlah Obat</label>
                                        <input type="text" name="quantity[]" id="quantity" class="form-control" placeholder="Jumlah">
                                    </div>
                                    <div class="col-3">
                                        <label for="satuan" class="form-label control-label">Anjuran</label>
                                        <input type="text" name="satuan[]" id="satuan" class="form-control" placeholder="Aturan">
                                    </div>
                                    <div class="col-1 d-flex align-items-end mt-auto pb-1">
                                        <button type="button" class="btn btn-sm btn-danger" id="buttonX" onclick="removeInput(this)"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>`;
        document.getElementById('multiple-obat').insertAdjacentHTML('beforeend', newInput);
    }

    function removeInput(buttonElement) {
        var inputContainer = buttonElement.parentElement.parentElement;
        inputContainer.remove();
    }
</script>
<!-- Auto Tambah Box Input End -->



</body>


</html>