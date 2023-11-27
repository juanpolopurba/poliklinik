<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container-fluid my-3">
    <?php $trxId = "";
    foreach ($queryPasienTrx as $pasien) :
        $trxId = $pasien->trxId; ?>
        <form id="formUser" action="<?= base_url() . '/home/updateDiagnosa/' . $pasien->trxId ?>" method="POST" enctype="multipart/form-data" class="py-1 px-1 border rounded" autocomplete="off">
            <!-- Start Left Form -->
            <div class="col-md mx-5">
                <div class="row">
                    <div class="col pb-1">
                        <span class="h2">Data Diagnosa</span>
                    </div>
                    <div class="col text-end">
                        <a href="<?= base_url('home/rekamMedis/' . $pasien->id_share . '/from_input_diagnosa'); ?>" class="btn btn-info fw-bold">Lihat Rekam Medis</a>
                    </div>
                    <hr>
                </div>
                <div class="row row-cols-lg-3">
                    <div class="col-md-4">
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
                        <div class="mb-2">
                            <label for="therapyClassification" class="form-label control-label">Therapy Classification</label>
                            <select name="therapyClassification" id="therapyClassification" class="form-select">
                                <option value="">Select Therapy Classification</option>
                                <option value="UNCLASSIFIED" <?= set_select('therapyClassification', 'UNCLASSIFIED'); ?>>UNCLASSIFIED</option>
                                <option value="FIRST AID" <?= set_select('therapyClassification', 'FIRST AID'); ?>>FIRST AID</option>
                                <option value="MEDICAL TREATMENT" <?= set_select('therapyClassification', 'MEDICAL TREATMENT'); ?>>MEDICAL TREATMENT</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="fitnessType" class="form-label control-label">Fitness Type</label>
                            <select name="fitnessType" id="fitnessType" class="form-select">
                                <option value="">Select Fitness Type</option>
                                <option value="FIT TO WORK" <?= set_select('fitnessType', 'FIT TO WORK'); ?>>FIT TO WORK</option>
                                <option value="UNFIT FOR WORK" <?= set_select('fitnessType', 'UNFIT FOR WORK'); ?>>UNFIT FOR WORK</option>
                                <option value="RESTRICTED TO WORK" <?= set_select('fitnessType', 'RESTRICTED TO WORK'); ?>>RESTRICTED TO WORK</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-4">
                            <label for="cbSuratSakit" class="form-label control-label d-block">Keterangan Surat</label>
                            <div class="form-check form-check-inline me-5">
                                <input type="checkbox" name="suratSakit" id="cbSuratSakit" class="form-check-input me-1" value="Y" <?= $suratSakit == true ? 'checked ' : '' ?><?= $suratSakit == true ? 'disabled' : '' ?>>
                                <label for="cbSuratSakit" class="form-check-label">Surat Sakit</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="suratRujuk" id="cbSuratRujuk" class="form-check-input me-1" value="Y" <?= $suratRujuk == true ? 'checked ' : '' ?><?= $suratRujuk == true ? 'disabled' : '' ?>>
                                <label for="cbSuratRujuk" class="form-check-label">Surat Rujuk</label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="keluhan" class="form-label control-label">Keluhan</label>
                            <textarea name="keluhan" class="form-control" id="keluhan" rows="1"><?= ucwords($pasien->keluhan); ?></textarea>
                        </div>
                        <div class="mb-2">
                            <label for="subjective" class="form-label control-label">Subjective</label>
                            <input type="text" name="subjective" class="form-control" id="subjective" value="<?= set_value('subjective'); ?>" placeholder="Subjective" oninput="capitalizeFirstLetter('subjective')">
                        </div>
                        <div class="mb-2">
                            <label for="objective" class="form-label control-label">Objective</label>
                            <?php
                            (!empty($pasien->tensi_drh) ? $tensiDarah = "TD : " . $pasien->tensi_drh : $tensiDarah = "");
                            (!empty($pasien->suhuBdn) ? $suhuBadan = " SB : " . $pasien->suhuBdn . "°C" : $suhuBadan = "");
                            (!empty($pasien->gulaDrh) ? $gulaDarah = " GDS : " . $pasien->gulaDrh : $gulaDarah = "");
                            ?>
                            <textarea name="objective" class="form-control" id="objective" rows="1"><?= $tensiDarah . $suhuBadan . $gulaDarah ?></textarea>
                        </div>
                        <div class="mb-2">
                            <label for="diagnosa" class="form-label control-label">Assessement (Diagnosis)</label>
                            <input type="text" name="diagnosa" class="form-control" id="diagnosa" value="<?= set_value('diagnosa'); ?>" placeholder="Diagnosa">
                        </div>
                        <div class="mb-2">
                            <label for="terapi" class="form-label control-label">Anjuran</label>
                            <textarea name="terapi" class="form-control" id="terapi" rows="1" placeholder="Anjuran Untuk Pasien"><?= set_value('terapi'); ?></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <div id="multiple-obat" class="border px-2 py-2 rounded-3">
                                <div class="row mb-1">
                                    <div class="col">
                                        <label for="Obat1" class="form-label control-label">Input Obat</label>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalObatRacikan">
                                            <i class='fas fa-plus'></i> Obat Racikan
                                        </button>
                                    </div>
                                    <div class="col text-end">
                                        <button type="button" class="btn btn-primary btn-sm" id="tambah-obat" onclick="addInputObat()"><i class='fas fa-plus'></i> Data Obat</button>
                                    </div>
                                </div>
                                <div class="tabel-obat">
                                    <div class="table-responsive border rounded-3 mb-1">
                                        <span class="fw-bold ms-1">Data Obat 1</span>
                                        <table class="table table-no-border">
                                            <tr>
                                                <td colspan="2">Nama Obat</td>
                                                <td><input type="text" class="form-control" name="Obat[]" id="Obat1" list="dataObat" autocomplete="off" placeholder="Nama Obat" value="<?= set_value('Obat1'); ?>" oninput="capitalizeFirstLetter('Obat1')"></td>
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
                                        <option value="<?= $obt->NamaObt; ?>" data-id="<?= $obt->IdObt; ?>"><?= strpos($obt->KeteranganObt, '+') !== false ? " (Racikan : $obt->KeteranganObt)" : " "; ?></option>
                                    <?php } //query All Data Diagnosa
                                    ?>
                                </datalist>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="d-flex justify-content-end pt-3 pb-3 pe-0" style="bottom: 0;
            width: 100%;
            left: 0;">
                <div class="container text-end p-0 m-0 pe-5">
                    <div class="row p-0 m-0">
                        <div class="col"></div>
                        <div class="col"></div>
                        <div class="col p-0 m-0"><a class="btn btn-lg btn-danger fw-bold  my-1 mx-auto" href="<?= base_url('home/dashboardDokter')  ?>">Batal</a>
                            <?php if ($pasien->suratRujuk == 'N' && $pasien->suratSakit == 'N') : ?>
                                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultDokter(event)">Simpan Data Pasien</button>
                            <?php elseif ($pasien->suratRujuk == 'N') : ?>
                                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUserNoSuratRujuk(event)">Simpan Data Pasien</button>
                            <?php elseif ($pasien->suratSakit == 'N') : ?>
                                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUserNoSuratSakit(event)">Simpan Data Pasien</button>
                            <?php else : ?>
                                <button type="submit" class="btn btn-lg btn-success fw-bold mx-auto" onclick="submitResultUser(event)">Simpan Data Pasien</button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </footer>
        <?php endforeach; ?>
        </form>
        <!-- Modal Surat Sakit Start -->
        <div class="modal modal-lg" tabindex="-1" id="modalSuratSakit" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">SURAT KETERANGAN SAKIT</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?= base_url('home/inputSuratSakit/' . $trxId); ?>" method="post" autocomplete="off" id="formSuratSakit">
                            <?php foreach ($queryPasienTrx as $surat) : ?>
                                <!-- Form Surat Sakit Start -->
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="idShare" class="form-label control-label">ID SHARE</label>
                                            <input type="text" name="idShare" class="form-control" id="idShare" value="<?= $surat->id_share; ?>" readonly>
                                            <input type="hidden" name="trxId" value="<?= $surat->trxId; ?>">
                                            <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama" class="form-label control-label">Nama Pasien</label>
                                            <input type="text" name="nama" class="form-control" id="nama" value="<?= $surat->nama; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="umur" class="form-label control-label">Usia</label>
                                            <input type="text" name="umur" class="form-control" id="umur" value="<?= $pasien->umur; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="jk" class="form-label control-label">Jenis Kelamin</label>
                                            <input type="text" name="jk" class="form-control" id="jk" value="<?= $pasien->Jk; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="posisi" class="form-label control-label">Department</label>
                                            <input type="text" name="posisi" class="form-control" id="posisi" value="<?= $pasien->posisi; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="dokNama" class="form-label control-label">Dokter</label>
                                            <select name="dokNama" id="dokNama" class="form-select">
                                                <option value="">Pilih Dokter Yang Bertugas</option>
                                                <?php foreach ($NamaDokter as $dokNama) : ?>
                                                    <option value="<?= $dokNama->nama; ?>" <?= $dokNama->nama == $dokterBertugas ? 'selected' : ''; ?>>Dr. <?= $dokNama->nama; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">Dari</span>
                                        <input type="text" class="form-control" id="tglAwal" name="tglAwal" placeholder="Tanggal Awal">
                                        <span class="input-group-text">Sampai</span>
                                        <input type="text" class="form-control" id="tglAkhir" name="tglAkhir" placeholder="Tanggal Akhir">
                                    </div>
                                </div>
                                <!-- Form Surat Sakit End -->
                            <?php endforeach; ?>
                    </div>
                    <div class=" modal-footer">
                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold" onclick="submitResultSuratSakit(event)">Buat Surat Sakit</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modal Surat Sakit End -->

        <!-- Modal Surat Rujuk Start -->
        <div class="modal modal-lg" tabindex="-1" id="modalSuratRujuk" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">SURAT RUJUK</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?= base_url('home/inputSuratRujuk/' . $trxId); ?>" method="post" autocomplete="off" id="formSuratRujuk" target="_self">
                            <?php foreach ($queryPasienTrx as $surat) : ?>
                                <!-- Form Surat Rujuk Start -->
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="idShare" class="form-label control-label">ID SHARE</label>
                                            <input type="text" name="idShare" class="form-control" id="idShare" value="<?= $surat->id_share; ?>" readonly>
                                            <input type="hidden" name="trxId" value="<?= $surat->trxId; ?>">
                                            <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama" class="form-label control-label">Nama Pasien</label>
                                            <input type="text" name="nama" class="form-control" id="nama" value="<?= $surat->nama; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tglLahir" class="form-label control-label">Tanggal Lahir</label>
                                            <input type="text" name="tglLahir" class="form-control" id="tglLahir" value="<?= $tglLahir; ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="jk" class="form-label control-label">Jenis Kelamin</label>
                                            <input type="text" name="jk" class="form-control" id="jk" value="<?= $pasien->Jk; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="tglForm" class="form-label control-label">Tanggal Pembuatan Surat</label>
                                            <input type="text" name="tglForm" class="form-control" id="tglForm" value="<?= date("Y-m-d") ?>" disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label for="dokNama" class="form-label control-label">Dokter</label>
                                            <select name="dokNama" id="dokNama" class="form-select">
                                                <option value="">Pilih Dokter Yang Bertugas</option>
                                                <?php foreach ($NamaDokter as $dokNama) : ?>
                                                    <option value="<?= $dokNama->nama; ?>" <?= $dokNama->nama == $dokterBertugas ? 'selected' : ''; ?>>Dr. <?= $dokNama->nama; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="diagnosis" class="form-label control-label">Diagnosis</label>
                                            <input type="text" name="diagnosis" class="form-control" id="diagnosis" placeholder="Diagnosis" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="pemeriksaan" class="form-label control-label">Permintaan Pemeriksaan</label>
                                            <input type="text" name="pemeriksaan" class="form-control" id="pemeriksaan" placeholder="Harap tidak menggunakan tanda '+' dalam inputan" required>
                                        </div>
                                    </div>
                                </div>
                                <!-- Form Surat Rujuk End -->
                            <?php endforeach; ?>
                    </div>
                    <div class=" modal-footer">
                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUsers(event)">Buat Surat Rujuk</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modal Surat Rujuk End -->

        <!-- Modal Tambah Obat Racikan Start -->
        <div class="modal modal-md" tabindex="-1" id="modalObatRacikan" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">TAMBAH DATA OBAT RACIKAN</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?= base_url('home/tambahDataObatRacikan/' . $trxId); ?>" method="post" autocomplete="off" id="formObatRacikan">
                            <?php foreach ($queryPasienTrx as $surat) : ?>
                                <!-- Form Surat Sakit Start -->
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="NamaObt" class="form-label control-label">Nama Obat</label>
                                            <input type="text" name="NamaObt" class="form-control" id="NamaObt" placeholder="Nama Racikan Obat">
                                        </div>
                                        <div class="mb-3">
                                            <label for="KeteranganObt" class="form-label control-label">Keterangan Campuran Obat</label>
                                            <input type="text" name="KeteranganObt" class="form-control" id="KeteranganObt" placeholder="Masukan Nama Obat">
                                        </div>
                                        <div class="mb-3">
                                            <label for="JenisObt" class="form-label control-label">Jenis Obat</label>
                                            <select name="JenisObt" id="JenisObt" class="form-select">
                                                <option value="">Pilih Jenis Obat</option>
                                                <option value="TABLET">TABLET</option>
                                                <option value="KAPSUL">KAPSUL</option>
                                                <option value="SIRUP">SIRUP</option>
                                                <option value="SUNTIK">SUNTIK</option>
                                                <option value="TETES">TETES</option>
                                                <option value="SALEP">SALEP</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="created_by" class="form-label control-label">Dokter</label>
                                            <select name="created_by" id="created_by" class="form-select">
                                                <option value="">Pilih Dokter Yang Membuat Racikan</option>
                                                <?php foreach ($NamaDokter as $dokNama) : ?>
                                                    <option value="<?= $dokNama->nama; ?>">Dr. <?= $dokNama->nama; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!-- Form Surat Sakit End -->
                            <?php endforeach; ?>
                    </div>
                    <div class=" modal-footer">
                        <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success fw-bold" onclick="submitRacikan(event)">Simpan Racikan Obat</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modal Tambah Obat Racikan End -->
</div>


<script type="text/javascript">
    const showModalCheckboxSuratSakit = document.getElementById('cbSuratSakit');
    const myModalSuratSakit = document.getElementById('modalSuratSakit');
    const showModalCheckboxSuratRujuk = document.getElementById('cbSuratRujuk');
    const myModalSuratRujuk = document.getElementById('modalSuratRujuk');
    // Menangani perubahan status modal
    myModalSuratSakit.addEventListener('hidden.bs.modal', function() {
        // Periksa apakah modal ditutup tanpa disubmit
        if (!myModalSuratSakit.classList.contains('show')) {
            // Kembalikan status checklist checkbox sesuai dengan modal
            showModalCheckboxSuratSakit.checked = false;
        }
    });

    showModalCheckboxSuratSakit.addEventListener('change', function() {
        if (showModalCheckboxSuratSakit.checked) {
            $('#modalSuratSakit').modal('show'); // Menampilkan modal
        } else {
            $('#modalSuratSakit').modal('hide'); // Menyembunyikan modal
        }
    });

    myModalSuratRujuk.addEventListener('hidden.bs.modal', function() {
        // Periksa apakah modal ditutup tanpa disubmit
        if (!myModalSuratRujuk.classList.contains('show')) {
            // Kembalikan status checklist checkbox sesuai dengan modal
            showModalCheckboxSuratRujuk.checked = false;
        }
    });

    showModalCheckboxSuratRujuk.addEventListener('change', function() {
        if (showModalCheckboxSuratRujuk.checked) {
            $('#modalSuratRujuk').modal('show'); // Menampilkan modal
        } else {
            $('#modalSuratRujuk').modal('hide'); // Menyembunyikan modal
        }
    });
</script>
<script>
    // Fungsi untuk menyimpan nilai input formUser ke sessionStorage
    function saveFormUserValues() {
        const formUser = document.getElementById('formUser');
        for (let i = 0; i < formUser.elements.length; i++) {
            const element = formUser.elements[i];
            if (element.type !== 'button' && element.type !== 'submit') {
                sessionStorage.setItem(element.name, element.value);
            }
        }
    }

    // Fungsi untuk mengembalikan nilai input formUser dari sessionStorage
    function restoreFormUserValues() {
        const formUser = document.getElementById('formUser');
        for (let i = 0; i < formUser.elements.length; i++) {
            const element = formUser.elements[i];
            if (element.name in sessionStorage) {
                element.value = sessionStorage.getItem(element.name);
            }
        }
    }

    // Panggil fungsi restoreFormUserValues saat halaman dimuat
    window.onload = restoreFormUserValues;

    // Menangani submit form
    document.getElementById('formUser').addEventListener('submit', function() {
        // Panggil fungsi saveFormUserValues sebelum form disubmit
        saveFormUserValues();
    });
</script>
<script>
    // Start Multitag Data Diagnosa 
    var input = document.querySelector('input[id=diagnosa')
    var tagify = new Tagify(input, {

        whitelist: [
            <?php foreach ($diagnosa as $row) : ?>
                <?= '"' . $row->KetDiagnosa . '"' . ',' ?>
            <?php endforeach; ?>
        ],
        dropdown: {
            position: "input",
            enabled: 0
        }
    })
    // End Multitag Data Diagnosa 

    // Start Multitag Data Diagnosa Surat Rujuk
    var input = document.querySelector('input[id=diagnosis')
    var tagify = new Tagify(input, {

        whitelist: [
            <?php foreach ($diagnosa as $row) : ?>
                <?= '"' . $row->KetDiagnosa . '"' . ',' ?>
            <?php endforeach; ?>
        ],
        dropdown: {
            position: "input",
            enabled: 0
        }
    })
    // End Multitag Data Diagnosa Surat Rujuk

    // Start Multitag Data Pemeriksaan 
    var input = document.querySelector('input[id=pemeriksaan')
    var tagify = new Tagify(input, {})
    // End Multitag Data Pemeriksaan 

    // Multitag Racikan Obat Start
    var input = document.querySelector('input[id=KeteranganObt')
    var tagify = new Tagify(input, {

        whitelist: [
            <?php foreach ($obtBukanRacikan as $obt) : ?>
                <?= '"' . $obt . '"' . ',' ?>
            <?php endforeach; ?>
        ],
        dropdown: {
            position: "input",
            enabled: 0
        }
    })
    // Multitag Racikan Obat End
</script>

<!-- Auto Tambah Box Input Start  -->
<script>
    var inputCountObt = 1;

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
                           <span class="input-group-text">/Hari</span>
                            </div>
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
<script>
    flatpickr("#tglAwal", {
        minDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglAkhir", {
        minDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglForm", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>

<script>
    function submitResultSuratSakit(e) {
        e.preventDefault();
        Swal.fire({
            title: "Apakah Anda Yakin?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formSuratSakit").submit();
            }
        });
    }

    function submitResultDokter(e) {
        e.preventDefault();
        Swal.fire({
            title: "Keterangan Surat",
            text: "Pasien Ini Belum Memiliki Surat Sakit & Surat Rujuk, Yakin Ingin Menyimpan Data Pasien ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formUser").submit();
            }
        });
    }

    function submitResultUserNoSuratSakit(e) {
        e.preventDefault();
        Swal.fire({
            title: "Keterangan Surat Sakit",
            text: "Pasien Ini Belum Memiliki Surat Sakit, Yakin Ingin Menyimpan Data Pasien ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formUser").submit();
            }
        });
    }

    function submitResultUserNoSuratRujuk(e) {
        e.preventDefault();
        Swal.fire({
            title: "Keterangan Surat Rujuk",
            text: "Pasien Ini Belum Memiliki Surat Rujuk, Yakin Ingin Menyimpan Data Pasien ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formUser").submit();
            }
        });
    }

    function submitRacikan(e) {
        e.preventDefault();
        Swal.fire({
            title: "Apakah Anda Yakin?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formObatRacikan").submit();
            }
        });
    }
</script>
</body>


</html>