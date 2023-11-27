<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-3">
    <!-- Start Left Form -->
    <form id="formUser" action="<?= base_url('home/InputDataPasien/'); ?>" method="post">
        <div class="col-md mx-5">
            <div class="col">
                <span class="h2">Input Data Pasien </span>
            </div>
            <hr class="mx-1 my-1">
            <div class="row ">
                <div class="col-md-6">
                    <div class="mb-2">
                        <label for="id_share" class="form-label control-label">ID SHARE</label>
                        <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' onkeyup="autofillData()" autofocus value="<?= set_value('id_share'); ?>">
                    </div>
                    <div class=" mb-2">
                        <label for="nama" class="form-label control-label">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off" value="<?= set_value('nama'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="umur" class="form-label control-label">Usia</label>
                        <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= set_value('umur'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="Jk" class="form-label control-label">Jenis Kelamin</label>
                        <input type="text" name="Jk" id="Jk" class="form-control" value="<?= set_value('Jk'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="posisi" class="form-label control-label">Departemen</label>
                        <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off" value="<?= set_value('posisi'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="plant" class="form-label control-label">Plant</label>
                        <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off" value="<?= set_value('plant'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                        <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-2">
                        <label for="dokNama" class="form-label control-label">Dokter</label>
                        <select name="dokNama" id="dokNama" class="form-select">
                            <option value="">Pilih Dokter Yang Bertugas</option>
                            <?php foreach ($NamaDokter as $dokNama) : ?>
                                <option value="<?= $dokNama->nama; ?>" <?= set_select('dokNama', $dokNama->nama); ?>>Dr. <?= $dokNama->nama; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label control-label d-block">Keterangan Berobat</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="rbKeterangan" id="inlineRadio1" value="Karyawan" <?php echo set_radio('rbKeterangan', 'Karyawan'); ?>>
                            <label class="form-check-label" for="inlineRadio1">Karyawan</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="rbKeterangan" id="inlineRadio2" value="Keluarga" <?php echo set_radio('rbKeterangan', 'Keluarga'); ?>>
                            <label class="form-check-label" for="inlineRadio2">Keluarga</label>
                        </div>
                        <div class="mt-1" id="selectContainer" style="display: none;">
                            <select name="hubKeluarga" id="hubKeluarga" class="form-select">
                                <option value="">Pilih Hubungan Keluarga</option>
                                <option value="Suami" <?= set_select('hubKeluarga', 'Suami'); ?>>Suami</option>
                                <option value="Istri" <?= set_select('hubKeluarga', 'Istri'); ?>>Istri</option>
                                <option value="Anak" <?= set_select('hubKeluarga', 'Anak'); ?>>Anak</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="consulType" class="form-label control-label">Consultation Type</label>
                        <select name="consulType" id="consulType" class="form-select">
                            <option value="">Pilih Jenis Konsultasi</option>
                            <option value="INJURY" <?= set_select('consulType', 'INJURY'); ?>>INJURY</option>
                            <option value="ILLNESS" <?= set_select('consulType', 'ILLNESS'); ?>>ILLNESS</option>
                            <option value="INDUCTION VISIT" <?= set_select('consulType', 'INDUCTION VISIT'); ?>>INDUCTION VISIT</option>

                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="incidentType" class="form-label control-label">Incident Type</label>
                        <select name="incidentType" id="incidentType" class="form-select">
                            <option value="">Pilih Jenis Insiden</option>
                            <option value="UNCLASSIFIED" <?= set_select('incidentType', 'UNCLASSIFIED'); ?>>UNCLASSIFIED</option>
                            <option value="WORK-RELATED" <?= set_select('incidentType', 'WORK-RELATED'); ?>>WORK-RELATED</option>
                            <option value="NON WORK-RELATED" <?= set_select('incidentType', 'NON WORK-RELATED'); ?>>NON WORK-RELATED</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="keluhan" class="form-label control-label">Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" id="keluhan" autocomplete="off" oninput="capitalizeFirstLetter('keluhan')" value="<?= set_value('keluhan'); ?>"></input>
                    </div>
                    <label for="tensi" class="form-label control-label">Tensi Darah</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" id="tensi" name="tensi" autocomplete="off" aria-label="Tensi" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= set_value('tensi'); ?>">
                        <span class="input-group-text">/</span>
                        <input type="text" class="form-control" id="darah" name="darah" autocomplete="off" aria-label="Darah" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= set_value('darah'); ?>">
                    </div>
                    <label for="suhuBdn" class="form-label control-label">Suhu Badan</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" id="suhuBdn" name="suhuBdn" autocomplete="off" onkeypress="return isNumberOrComma(event)" value="<?= set_value('suhuBdn'); ?>">
                        <span class="input-group-text">°C</span>
                    </div>
                    <label for="gulaDrh" class="form-label control-label">Gula Darah</label>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" id="gulaDrh" name="gulaDrh" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' value="<?= set_value('gulaDrh'); ?>">
                        <span class="input-group-text">mg/dL</span>
                    </div>
                    <div class="col">
                        <div class="" style="margin-bottom: 45px;">
                            <label for="petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                            <input type="text" name="medicOfficer" id="medicOfficer" autocomplete="off" class="form-control" value="<?= $login['nama']; ?>">
                            <input type="hidden" name="petugasKlinik" class="form-control" id="petugasKlinik" value="<?= $login['nama']; ?>" readonly>
                            <small>Jika Petugas Lebih Dari 1 Isi Form Dengan : (Nama Petugas & Nama Petugas)</small>
                        </div>

                        <div class="float-end pt-3">
                            <a class="btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home' ?><?= ($login['roleId'] == 'DOKTER') ? '/dashboardDokter' : '/dashboardUser'; ?>"><i class="fas fa-times"></i> Tutup</a>
                            <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)"> <i class='fas fa-plus-circle'> </i> Tambah Data</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<!-- Event Untuk Radio Button Keterangan Berobat -->
<script>
    const rbKaryawan = document.getElementById('inlineRadio1');
    const rbKeluarga = document.getElementById('inlineRadio2');
    const selectContainer = document.getElementById('selectContainer');


    rbKaryawan.addEventListener('change', function() {
        selectContainer.style.display = 'none';
    });

    rbKeluarga.addEventListener('change', function() {
        selectContainer.style.display = 'block';
    });
</script>
<script>
    function autofillData() {
        var id_share = document.getElementById('id_share').value;
        var nama = document.getElementById("nama");
        var umur = document.getElementById("umur");
        var posisi = document.getElementById("posisi");
        var plant = document.getElementById("plant");
        var JenisKelamin = document.getElementById("Jk");

        if (id_share !== null) {
            $.ajax({
                type: 'POST',
                url: '<?= base_url("home/getKaryawanByNik"); ?>',
                data: {
                    id_share: id_share
                },
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        nama.value = response.namaKaryawan;
                        umur.value = response.umur;
                        posisi.value = response.posisi;
                        plant.value = response.plant;
                        JenisKelamin.value = response.jk;

                        // Set Atrribut Readonly di masing masing kolom
                        nama.setAttribute("readonly", true);
                        posisi.setAttribute("readonly", true);
                        plant.setAttribute("readonly", true);
                        JenisKelamin.setAttribute("readonly", true);
                        if (response.umur != "") {
                            umur.setAttribute("readonly", true);
                        }


                    } else {
                        // Jika NIK tidak ditemukan, hapus atribut readonly & mengosongkan kolom input
                        nama.removeAttribute("readonly");
                        umur.removeAttribute("readonly");
                        posisi.removeAttribute("readonly");
                        plant.removeAttribute("readonly");
                        JenisKelamin.removeAttribute("readonly");
                        document.getElementById("nama").value = "";
                        document.getElementById("umur").value = "";
                        document.getElementById("posisi").value = "";
                        document.getElementById("plant").value = "";
                        document.getElementById("Jk").value = "";
                        // Set radio button jenis kelamin ke default
                        // jenisKelaminPria.checked = false;
                        // jenisKelaminWanita.checked = false;
                    }
                }
            });
        } else {
            // Jika NIK kosong, hapus atribut readonly & Hapus Bekas Pencarian Sebelumnya
            nama.removeAttribute("readonly");
            umur.removeAttribute("readonly");
            posisi.removeAttribute("readonly");
            plant.removeAttribute("readonly");
            JenisKelamin.removeAttribute("readonly");
            document.getElementById("nama").value = "";
            document.getElementById("umur").value = "";
            document.getElementById("posisi").value = "";
            document.getElementById("plant").value = "";
            document.getElementById("Jk").value = "";
            // Set radio button jenis kelamin ke default
            jenisKelaminPria.checked = false;
            jenisKelaminWanita.checked = false;
        }
    }
</script>
<!-- Autofill End -->
<script>
    function isNumberOrComma(event) {
        const charCode = (event.which) ? event.which : event.keyCode;
        const inputChar = String.fromCharCode(charCode);
        return /[0-9,]/.test(inputChar);
    }
</script>
<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>