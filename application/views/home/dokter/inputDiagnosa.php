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
                        <label for="tensi_drh1" class="form-label control-label">Tensi Darah</label>
                        <div class="input-group mb-3">
                            <?php $tensi = explode('/', $pasien->tensi_drh) ?>
                            <input type="text" class="form-control" id="tensi_drh1" name="tensi" autocomplete="off" aria-label="Tensi" value="<?= $tensi[0]; ?>" readonly>
                            <span class="input-group-text">/</span>
                            <input type="text" class="form-control" id="tensi_drh2" name="darah" autocomplete="off" aria-label="Darah" value="<?= $tensi[1]; ?>" readonly>
                        </div>
                        <label for="suhuBdn" class="form-label control-label">Suhu Badan</label>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" id="suhuBdn" name="suhuBdn" autocomplete="off" value="<?= $pasien->suhuBdn; ?>" readonly>
                            <span class="input-group-text">°C</span>
                        </div>
                        <label for="gulaDrh" class="form-label control-label">Gula Darah</label>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" id="gulaDrh" name="gulaDrh" autocomplete="off" value="<?= $pasien->gulaDrh; ?>" readonly>
                            <span class="input-group-text">mg/dL</span>
                        </div>
                        <div class="mb-2">
                            <label for="therapyClassification" class="form-label control-label">Klasifikasi Terapi</label>
                            <select name="therapyClassification" id="therapyClassification" class="form-select">
                                <option value="">Pilih Klasifikasi Terapi</option>
                                <option value="UNCLASSIFIED" <?= set_select('therapyClassification', 'UNCLASSIFIED'); ?>>UNCLASSIFIED</option>
                                <option value="FIRST AID" <?= set_select('therapyClassification', 'FIRST AID'); ?>>FIRST AID</option>
                                <option value="MEDICAL TREATMENT" <?= set_select('therapyClassification', 'MEDICAL TREATMENT'); ?>>MEDICAL TREATMENT</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="fitnessType" class="form-label control-label">Status Kebugaran</label>
                            <select name="fitnessType" id="fitnessType" class="form-select">
                                <option value="">Pilih Status Kebugaran</option>
                                <option value="FIT TO WORK" <?= set_select('fitnessType', 'FIT TO WORK'); ?>>FIT TO WORK</option>
                                <option value="UNFIT FOR WORK" <?= set_select('fitnessType', 'UNFIT FOR WORK'); ?>>UNFIT FOR WORK</option>
                                <option value="RESTRICTED TO WORK" <?= set_select('fitnessType', 'RESTRICTED TO WORK'); ?>>RESTRICTED TO WORK</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label for="cbSuratSakit" class="form-label control-label d-block">Keterangan Surat</label>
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
                                        <label for="KetDiagnosa1" class="form-label control-label">Input Diagnosa</label>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm d-inline" id="tambah-diagnosa" onclick="addInputDiagnosa()"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <div class="mt-3 mb-3 row align-items-center">
                                    <div class="col">
                                        <input type="text" class="form-control" name="KetDiagnosa[]" id="KetDiagnosa1" list="dataDiagnosa" autocomplete="off" placeholder="Masukkan Diagnosa" oninput="selectDiagnosa(this)" value="<?= set_value('KetDiagnosa[]'); ?>">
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
                            <textarea name="terapi" class="form-control" id="terapi" rows="3" placeholder="Anjuran Untuk Pasien"><?= set_value('terapi'); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <div id="multiple-obat" class="border px-2 py-2 rounded-3">
                                <div class="row mb-1">
                                    <div class="col">
                                        <label for="Obat1" class="form-label control-label">Input Obat</label>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm d-inline" id="tambah-obat" onclick="addInputObat()"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <div class="tabel-obat">
                                    <div class="table-responsive border rounded-3 mb-1">
                                        <span class="fw-bold ms-1">Data Obat 1</span>
                                        <table class="table table-no-border">
                                            <tr>
                                                <td colspan="2">Nama Obat</td>
                                                <td><input type="text" class="form-control" name="Obat[]" id="Obat1" list="dataObat" autocomplete="off" placeholder="Nama Obat"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Jumlah Obat</td>
                                                <td><input type="text" name="quantity[]" id="quantity1" class="form-control" placeholder="Jumlah Obat" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57'></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">Aturan Penggunaan</td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="text" name="aturan[]" id="aturan1" class="form-control" placeholder="Aturan Penggunaan Obat" autocomplete="off" aria-describedby="aturanHelp">
                                                        <span class="input-group-text">/Hari</span>
                                                    </div>

                                                </td>
                                            </tr>
                                        </table>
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
        <footer class="d-flex justify-content-end pt-3 pb-3 pe-0" style="bottom: 0;
            width: 100%;
            left: 0;">
            <div class="container text-end p-0 m-0 pe-5">
                <div class="row p-0 m-0">
                    <div class="col"></div>
                    <div class="col"></div>
                    <div class="col p-0 m-0"><a class="btn btn-lg btn-danger fw-bold  my-1 mx-auto" href="<?= base_url('home/dashboardDokter')  ?>">Batal</a>
                        <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUser(event)">Simpan Data Pasien</button>
                    </div>

                </div>
            </div>
        </footer>
        </form>
</div>



<!-- Auto Tambah Box Input Start -->
<script>
    var inputCount = 1;
    var inputCountObt = 1;

    function addInputDiagnosa() {
        inputCount++;
        var newInput = '<div class="mt-3 mb-3 row align-items-center"><div class="col"><input type="text" class="form-control" name="KetDiagnosa[]" id="KetDiagnosa' + inputCount + '" list="dataDiagnosa" autocomplete="off" placeholder="Masukkan Diagnosa" oninput="selectDiagnosa(this)"></div><div class="col-auto"><button type="button" class="btn btn-danger btn-sm" onclick="removeInput(this)"><i class="fas fa-times"></i></button></div></div>';
        document.getElementById('multiple-diagnosa').insertAdjacentHTML('beforeend', newInput);
    }

    function addInputObat() {
        inputCountObt++;
        var newInput = `<div class="table-responsive border rounded-3 mb-1">
        <div class="sectionObat">
            <div class="d-flex">
                    <div class="col">
                        <span class="ps-1 fw-bold">Data Obat ${inputCountObt}</span>
                    </div>
                    <div class="col text-end ps-0 ms-0">
                        <button type="button" id="btnHapusObat" class="btn btn-danger btn-sm fw-bold" onclick="removeInputObat(this)">x</button>
                    </div>
                </div>
                <table class="table table-no-border">
                    <tr>
                       <td colspan="2">Nama Obat</td>
                       <td><input type="text" class="form-control" name="Obat[]" id="Obat${inputCountObt}" list="dataObat" autocomplete="off" placeholder="Nama Obat"></td>
                   </tr>
                   <tr>
                       <td colspan="2">Jumlah Obat</td>
                      <td><input type="text" name="quantity[]" id="quantity${inputCountObt}" class="form-control" placeholder="Jumlah Obat" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57'></td>
                  </tr>
                 <tr>
                     <td colspan="2">Aturan Penggunaan</td>
                      <td>
                           <div class="input-group">
                          <input type="text" name="aturan[]" id="aturan${inputCountObt}" class="form-control" placeholder="Aturan Penggunaan Obat" autocomplete="off" aria-describedby="aturanHelp">
                           <span class="input-group-text">Hari</span>
                            </div>
                            <div id="aturanHelp" class="form-text">(Contoh Input Data : 3x1)</div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>`;
        document.getElementById('multiple-obat').insertAdjacentHTML('beforeend', newInput);
    }

    function removeInputObat(buttonElement) {
        inputCountObt--;
        var inputContainer = buttonElement.closest(".table-responsive");
        inputContainer.remove();
    }

    function removeInput(buttonElement) {
        var inputContainer = buttonElement.parentElement.parentElement;
        inputContainer.remove();
    }
</script>
<!-- Auto Tambah Box Input End -->



</body>


</html>