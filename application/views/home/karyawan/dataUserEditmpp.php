<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container-sm mt-3">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><?= $title ?></h1>
    </div>
    <?php foreach ($getDataUserById as $user) : ?>
        <form id="formUser" action="<?= base_url() . 'home/userEditmppAksi/' . $user->id_share ?>" method="post" enctype="multipart/form-data">
            <div class="container-md">
                <div class="row">
                    <div class="col-md-2 d-flex justify-content-center border border-dark">
                        <img id="imagePreview" class="mx-1 my-1 " src="<?= base_url('foto-karyawan/') . $user->fotoKaryawan; ?>" width="110%" alt=" Foto Karyawan">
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
                            <label for="fotoKaryawan" class="form-label control-label">Ubah Foto Via File</label>
                            <input type="file" name="fotoKaryawan" class="form-control mb-1" id="fotoKaryawan" accept=".jpg, .jpeg, .png">
                            <small>(Kosongkan Jika Tidak Mengubah Foto Karyawan & Maksimal File Foto 5MB)</small><br>
                            <!-- <button type="button" class="btn btn-sm btn-primary fw-bold mt-1 mb-1" data-bs-toggle="modal" data-bs-target="#DataObatDokter">Ambil Foto Via Camera</button> -->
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
            <!-- <div class="modal fade" id="DataObatDokter" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <strong>
                                <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Diagnosa | <?= date("Y-m-d H:i:s") ?></h5>
                            </strong>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <video id="video" class="form-control" autoplay></video>
                            <button id="capture" class="btn btn-primary">Ambil Foto</button>
                            <img id="capturedImage" style="display: none;" class="mt-3" width="100%" alt="Gambar yang diambil">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" aria-label="Close">Tutup</button>
                            <button type="button" class="btn btn-primary" id="useImage">Gunakan Gambar</button>
                        </div>
                    </div>
                </div>
            </div> -->
        </form>
    <?php endforeach ?>
</div>
<!-- <script>
    const video = document.getElementById('video');
    const captureButton = document.getElementById('capture');
    const capturedImage = document.getElementById('capturedImage');
    const useImageBtn = document.getElementById('useImage');

    let stream;

    captureButton.addEventListener('click', () => {
        navigator.mediaDevices
            .getUserMedia({
                video: true
            })
            .then((mediaStream) => {
                stream = mediaStream;
                video.srcObject = mediaStream;
                video.style.display = 'block';
                captureButton.style.display = 'none';
                useImageBtn.style.display = 'block';
            })
            .catch((error) => {
                console.error('Gagal mengakses kamera:', error);
            });
    });

    useImageBtn.addEventListener('click', () => {
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
        }

        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Konversi gambar yang diambil menjadi data URL
        const imageData = canvas.toDataURL('image/jpeg'); // Anda dapat mengganti format gambar jika perlu

        // Tampilkan gambar yang diambil di modal
        capturedImage.src = imageData;
        capturedImage.style.display = 'block';
    });
</script> -->
<!-- <script>
    useImageBtn.addEventListener('click', () => {
        if (capturedImage.src && capturedImage.style.display !== 'none') {
            const imageData = capturedImage.src;
            const fotoKaryawanInput = document.getElementById('fotoKaryawan');
            fotoKaryawanInput.value = imageData;
        }
    });
</script> -->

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