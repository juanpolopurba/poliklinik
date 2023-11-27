<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container-sm mt-3">
    <div class="text-center mb-3">
        <h1 class="fw-bold"><?= $title ?></h1>
        <hr>
    </div>
    <form id="formUser" action="<?= base_url() . 'home/tambahDataKaryawan' ?>" method="post" enctype="multipart/form-data">
        <div class="container-md">
            <div class="row">
                <!-- Start Left Form -->
                <div class="col-md mx-5">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_share" class="form-label control-label">ID SHARE</label>
                                <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off">
                                <input type="hidden" name="created_by" value="<?= $login['username']; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="namaKaryawan" class="form-label control-label">Nama Karyawan</label>
                                <input type="text" name="namaKaryawan" class="form-control" id="namaKaryawan" autocomplete="off" oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="mb-3">
                                <label for="tgl_lahir" class="form-label control-label">Tanggal Lahir</label>
                                <input type="text" name="tgl_lahir" class="form-control" id="tgl_lahir" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="posisi" class="form-label control-label">Departemen</label>
                                <input type="text" name="posisi" class="form-control" id="posisi" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="plant" class="form-label control-label">Plant</label>
                                <input type="text" name="plant" class="form-control" id="plant" oninput="this.value = this.value.toUpperCase()" autocomplete="off" value="<?= $login['plant_id']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk1" value="PRIA">
                                    <label class="form-check-label py-2 px-1" for="Jk1">
                                        PRIA
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk2" value="WANITA">
                                    <label class="form-check-label py-2 px-1" for="Jk2">
                                        WANITA
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="foto" class="form-label control-label">Foto Karyawan</label>
                            <input type="file" class="form-control" name="fotoKaryawan" id="fotoKaryawan" accept="image/*">
                            <small>(Maksimal File Foto 5 MB)</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="imagePreview" class="form-label control-label">Preview Foto</label>
                            <img id="imagePreview" src="#" class="form-control" alt="Preview Gambar" style="max-width: 100%; max-height: 100%;">
                        </div>
                    </div>
                </div>
                <div class="float-end py-2">
                    <button type="submit" class="float-end btn btn-success fw-bold" onclick="submitResultUser(event);">
                        <i class='fas fa-plus-circle'></i> Tambah Data</button>
                    <a class="float-end btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home/dataUsermpp' ?>"><i class="fas fa-times"></i> Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            imagePreview.src = "#"; // Reset the image source if no file is selected
        }
    }

    $('#fotoKaryawan').change(function() {
        previewImage(this);
    });
</script>
<script>
    flatpickr("#tgl_lahir", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
</body>

</html>