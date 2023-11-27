<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-3">
    <form id="formUser" action="<?= base_url('home/inputDataBerobatLuar/'); ?>" method="post" autocomplete="off">
        <div class="col-md mx-5">
            <div class="row">
                <div class="col text-center">
                    <span class="h2">Input Data Berobat Luar</span>
                </div>
                <hr class="mt-1">
            </div>
            <div class="row ">
                <div class="col-md-6">
                    <div class="mb-2">
                        <label for="idShare" class="form-label control-label">ID SHARE</label>
                        <input type="text" name="idShare" class="form-control" id="idShare" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' onkeyup="autofillData()" autofocus>
                        <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                        <input type="hidden" name="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                    </div>
                    <div class=" mb-2">
                        <label for="nama" class="form-label control-label">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label for="umur" class="form-label control-label">Usia</label>
                        <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' readonly>
                    </div>
                    <div class="mb-2">
                        <label for="Jk" class="form-label control-label">Jenis Kelamin</label>
                        <input type="text" name="Jk" id="Jk" class="form-control" readonly>
                    </div>
                    <div class="mb-2">
                        <label for="posisi" class="form-label control-label">Departemen</label>
                        <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label for="plant" class="form-label control-label">Plant</label>
                        <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off">
                    </div>
                    <div class=" mb-2">
                        <label for="tglTerimaForm" class="form-label control-label">Tanggal Terima Form</label>
                        <input type="text" class="form-control" id="tglTerimaForm" name="tglTerimaForm" value="<?= date('Y-m-d'); ?>" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class=" mb-2">
                        <label for="tglPengobatan" class="form-label control-label">Tanggal Pengobatan</label>
                        <input type="text" class="form-control" id="tglPengobatan" name="tglPengobatan" placeholder="Tanggal Pengobatan">
                    </div>
                    <div class="mb-2">
                        <label for="namaTempat" class="form-label control-label">Nama Klinik / Rumah Sakit</label>
                        <input type="text" name="namaTempat" class="form-control" id="namaTempat" value="<?= set_value('namaTempat'); ?>" oninput="this.value = this.value.toUpperCase()" placeholder="Nama Rumah Sakit / Klinik">
                    </div>
                    <div class="mb-2">
                        <label for="namaDokter" class="form-label control-label">Nama Dokter</label>
                        <input type="text" name="namaDokter" class="form-control" id="namaDokter" value="<?= set_value('namaDokter'); ?>" oninput="this.value = this.value.toUpperCase()" placeholder="Nama Dokter">
                    </div>
                    <label for="tglAwalSurDok" class="form-label control-label">Keterangan Surat Dokter</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text">Dari</span>
                        <input type="date" class="form-control" placeholder="Tanggal Awal" aria-label="Tanggal-Awal" id="tglAwalSurDok" name="tglAwalSurDok">
                        <span class="input-group-text">Sampai</span>
                        <input type="date" class="form-control" placeholder="Tanggal Akhir" aria-label="Tanggal-Akhir" id="tglAkhirSurDok" name="tglAkhirSurDok">
                    </div>
                    <div class="mb-2">
                        <label for="keterangan" class="form-label control-label">Keterangan Pengobatan</label>
                        <input type="text" name="keterangan" class="form-control" id="keterangan" value="<?= set_value('keterangan'); ?>" placeholder="Keterangan Pengobatan">
                    </div>
                    <div class="mb-2">
                        <label for="diagnosa" class="form-label control-label">Diagnosa</label>
                        <input type="text" name="diagnosa" class="form-control" id="diagnosa" value="<?= set_value('diagnosa'); ?>" placeholder="Diagnosa">
                    </div>
                    <div class="mb-2">
                        <label for="therapi" class="form-label control-label">Obat Yang Diberikan</label>
                        <input type="text" name="therapi" class="form-control" id="therapi" value="<?= set_value('therapi'); ?>" placeholder="Obat Yang Di Berikan">
                    </div>
                    <div class="float-end pt-5 pb-3">
                        <a class="btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home' ?><?= ($login['roleId'] == 'DOKTER') ? '/dashboardDokter' : '/dashboardUser'; ?>"><i class="fas fa-times"></i> Tutup</a>
                        <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)"> <i class='fas fa-plus-circle'> </i> Tambah Data</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Start Multitag Diagnosa
    var input = document.querySelector('input[id=diagnosa]')
    var tagify = new Tagify(input, {

        whitelist: [
            <?php foreach ($queryAllDiagnosa as $row) : ?>
                <?= '"' . $row->KetDiagnosa . '"' . ',' ?>
            <?php endforeach; ?>
        ],
        dropdown: {
            position: "input",
            enabled: 0
        }
    });
    // End Multitag Diagnosa
    // Start Multitag Therapi
    var input = document.querySelector('input[id=therapi]')
    var tagify = new Tagify(input)
    // End Multitag Therapi
</script>
<script>
    function autofillData() {
        var id_share = document.getElementById('idShare').value;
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
    flatpickr("#tglTerimaForm", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglPengobatan", {
        maxDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglAwalSurDok", {
        maxDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglAkhirSurDok", {
        maxDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>