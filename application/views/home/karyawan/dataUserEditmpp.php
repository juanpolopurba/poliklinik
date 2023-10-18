<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container-sm mt-3">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><?= $title ?></h1>
        <h5><?= date("Y-m-d H:i:s"); ?></h5>
    </div>
    <?php foreach ($getDataUserById as $user) : ?>
        <form id="formUser" action="<?= base_url() . 'home/userEditmppAksi/' . $user->id_share ?>" method="post" enctype="multipart/form-data">
            <div class="container-md">
                <div class="row">
                    <div class="col-md-2 d-flex justify-content-center border border-dark">
                        <img id="imagePreview" class="mx-1 my-1 " src="<?= base_url('foto-karyawan/') . $user->fotoKaryawan; ?>" width="100%" alt="Foto Karyawan">
                    </div>
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="id_share" class="form-label control-label">ID SHARE</label>
                            <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" value="<?= $user->id_share; ?>">
                            <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="namaKaryawan" class="form-label control-label">Nama Karyawan</label>
                            <input type="text" name="namaKaryawan" class="form-control" id="namaKaryawan" autocomplete="off" value="<?= $user->namaKaryawan; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_lahir" class="form-label control-label">Tanggal Lahir</label>
                            <input type="text" name="tgl_lahir" class="form-control" id="tgl_lahir" autocomplete="off" value="<?= $user->tgl_lahir; ?>">
                        </div>
                        <div class="form-group mb-3">
                            <label for="fotoKaryawan" class="form-label control-label">Ubah Foto</label>
                            <input type="file" name="fotoKaryawan" class="form-control" id="fotoKaryawan" value="<?= $user->fotoKaryawan; ?>">
                            <small>(Kosongkan Jika Tidak Mengubah Foto Karyawan)</small>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="posisi" class="form-label control-label">Departemen</label>
                            <input type="text" name="posisi" class="form-control" id="posisi" oninput="this.value = this.value.toUpperCase()" autocomplete="off" value="<?= $user->posisi; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="plant" class="form-label control-label">Plant</label>
                            <input type="text" name="plant" class="form-control" id="plant" oninput="this.value = this.value.toUpperCase()" autocomplete="off" value="<?= $user->plant; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input px-3 pt-3 pb-3" <?= ($user->jk == 'Pria') ? 'checked' : '' ?> type="radio" name="Jk" id="Jk1" value="Pria">
                                <label class="form-check-label py-2 px-1" for="Jk1">
                                    PRIA
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input px-3 pt-3 pb-3" <?= ($user->jk == 'Wanita') ? 'checked' : '' ?> type="radio" name="Jk" id="Jk2" value="Wanita">
                                <label class="form-check-label py-2 px-1" for="Jk2">
                                    WANITA
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="float-end py-2">
                        <button type="submit" class="float-end btn btn-success fw-bold" onclick="submitResultUser(event);">
                            <i class='fas fa-plus-circle'></i> Ubah Data</button>
                        <a class="float-end btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home/dataUsermpp' ?>"><i class="fas fa-times"></i> Batal</a>

                    </div>
                </div>
            </div>
        </form>
    <?php endforeach ?>
</div>
<script>
    flatpickr("#tgl_lahir", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<script>
    function previewImage(input) {
        var input = document.getElementById('fotoKaryawan');
        var imagePreview = document.getElementById('imagePreview');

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
</body>

</html>