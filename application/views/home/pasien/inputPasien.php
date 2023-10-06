<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <form id="formUser" action="<?= base_url() . '/home/inputdatapasien' ?>" method="POST" enctype="multipart/form-data">

        <!-- Start Left Form -->
        <div class="container">
            <div class="col-md mx-5">
                <div>
                    <span class="h2">Input Data Pasien | </span>
                    <span class="h5"><?= date("d-m-Y | h:i:s") ?></span>
                    <hr>
                </div>

                <div class="row ">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_share" class="form-label control-label">ID SHARE</label>
                            <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57' onkeyup="autofillData()">
                        </div>
                        <div class=" mb-3">
                            <label for="nama" class="form-label control-label">Nama</label>
                            <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="umur" class="form-label control-label">Umur</label>
                            <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" onkeypress='return event.charCode >=48 && event.charCode <=57'>
                        </div>
                        <div class="mb-3">
                            <label for="posisi" class="form-label control-label">Departemen</label>
                            <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_pria" value="PRIA">
                                <label class="form-check-label py-2 px-1" for="Jk_pria">
                                    PRIA
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_wanita" value="WANITA">
                                <label class="form-check-label py-2 px-1" for="Jk_wanita">
                                    WANITA
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="keluhan" class="form-label control-label">Keluhan</label>
                            <textarea type="text" name="keluhan" class="form-control" id="keluhan" autocomplete="off"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="plant" class="form-label control-label">Plant</label>
                            <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off">
                        </div>
                        <div class=" mb-3">
                            <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                            <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= date('Y-m-d'); ?>">
                        </div>
                        <div class=" mb-3">
                            <label for="tensi_drh" class="form-label control-label">Tensi Darah</label>
                            <input type="text" class="form-control" id="tensi_drh" name="tensi_drh">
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
            </div>
    </form>
</div>
<script>
    function autofillData() {
        var id_share = document.getElementById('id_share').value;
        var nama = document.getElementById("nama");
        var umur = document.getElementById("umur");
        var posisi = document.getElementById("posisi");
        var plant = document.getElementById("plant");
        var jenisKelaminPria = document.getElementById("Jk_pria");
        var jenisKelaminWanita = document.getElementById("Jk_wanita");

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

                        // Set Atrribut Readonly di masing masing kolom
                        nama.setAttribute("readonly", true);
                        posisi.setAttribute("readonly", true);
                        plant.setAttribute("readonly", true);
                        if (response.umur != "") {
                            umur.setAttribute("readonly", true);
                        }

                        // Set radio button jenis kelamin berdasarkan data response
                        if (response.jk === "Pria") {
                            jenisKelaminPria.checked = true;
                        } else if (response.jk === "Wanita") {
                            jenisKelaminWanita.checked = true;
                        }
                    } else {
                        // Jika NIK tidak ditemukan, hapus atribut readonly & mengosongkan kolom input
                        nama.removeAttribute("readonly");
                        umur.removeAttribute("readonly");
                        posisi.removeAttribute("readonly");
                        plant.removeAttribute("readonly");
                        document.getElementById("nama").value = "";
                        document.getElementById("umur").value = "";
                        document.getElementById("posisi").value = "";
                        document.getElementById("plant").value = "";
                        // Set radio button jenis kelamin ke default
                        jenisKelaminPria.checked = false;
                        jenisKelaminWanita.checked = false;
                    }
                }
            });
        } else {
            // Jika NIK kosong, hapus atribut readonly & Hapus Bekas Pencarian Sebelumnya
            nama.removeAttribute("readonly");
            umur.removeAttribute("readonly");
            posisi.removeAttribute("readonly");
            plant.removeAttribute("readonly");
            document.getElementById("nama").value = "";
            document.getElementById("umur").value = "";
            document.getElementById("posisi").value = "";
            document.getElementById("plant").value = "";
            // Set radio button jenis kelamin ke default
            jenisKelaminPria.checked = false;
            jenisKelaminWanita.checked = false;
        }
    }
</script>
<!-- Autofill End -->
<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

</body>


</html>