<div class="container-fluid px-5">
    <div class="py-0 d-inline">
        <div class="row justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-4">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA KARYAWAN</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url() . 'home' ?><?= ($login['roleId'] == 'DOKTER') ? '/dashboardDokter' : '/dashboardUser'; ?>" class="me-1"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                <i class="fa fa-arrow-alt-circle-left"></i> Kembali
                            </button></a>
                        <a href="<?= base_url('home/tambahDataKaryawan'); ?>"><button type="button" class="btn btn-success tombolTambahData text-center fw-bold">
                                <i class='fas fa-plus-circle'></i> Tambah Data
                            </button></a>
                        <a href="<?= base_url('/home/dataUsermpp') ?>" class="ms-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
                                <i class="fa fa-retweet"></i> Refresh
                            </button></a>
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <?php if (isset($error)) {
        echo $error;
    } ?>


    <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_inputDataKaryawan">
        <thead>
            <tr>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Plant</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">ID SHARE</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Karyawan</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Jenis Kelamin</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Tanggal Lahir</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Department</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Foto</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $count = 1;
            foreach ($queryAllKaryawan as $row) :
                $id = $row->id_share;
                $nama = $row->namaKaryawan;
                $jk = $row->jk;
                $tgl_lahir = $row->tgl_lahir;
                $posisi = $row->posisi;
                $plant = $row->plant;
                $foto = $row->fotoKaryawan;
            ?>
                <tr class="align-middle">
                    <td class="text-center"><?= $count++ ?></td>
                    <td class="text-center"><?= $row->plant ?></td>
                    <td class="text-center"><?= $row->id_share ?></td>
                    <td class="text-center"><?= $row->namaKaryawan ?></td>
                    <td class="text-center"><?= $row->jk ?></td>
                    <td class="text-center"><?= $row->tgl_lahir ?></td>
                    <td class="text-center"><?= $row->posisi ?></td>
                    <?php if ($row->fotoKaryawan == 'foto-karyawan-default.png' || $row->fotoKaryawan == null) : ?>
                        <td class="text-center">Tidak Ada Foto</td>
                    <?php else : ?>
                        <td class="text-center"><?= $row->fotoKaryawan ?></td>
                    <?php endif; ?>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#dataKaryawan-<?= $row->id_share ?>"><i class="far fa-address-card"></i></button>
                        <a href="<?= base_url('/home/dataUserEditmpp/') ?><?= $row->id_share ?>" class="btn btn-sm btn-success fw-bold my-1"><i class="fas fa-edit"></i></a>
                        <button type="button" onclick="deleteResult('<?= base_url('home/deleteDataUsermpp/') ?><?= $row->id_share ?>');" class="btn btn-sm btn-danger fw-bold"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                <!-- Start Modal Informasi Data Karyawan-->
                <div class="modal fade" id="dataKaryawan-<?= $id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class=" modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabel">Data Karyawan | <?= $nama ?></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- menampilkan foto karyawan -->
                                    <div class="col-md-4">
                                        <img src="<?= base_url() . '/foto-karyawan/' . $row->fotoKaryawan ?> " class="card-img-top" alt="Foto-Karyawan">
                                    </div>
                                    <!-- menampilkan keterangan karyawan -->
                                    <div class="col-md-8">
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="id_share" class="col-sm-4 col-form-label">ID SHARE</label>
                                                <input type="text" class="form-control" name="id_share" id="id_share" value="<?= $id; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="namaKaryawan" class="col-sm-4 col-form-label">NAMA</label>
                                                <input type="text" class="form-control" name="namaKaryawan" id="namaKaryawan" value="<?= $nama; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="jk" class="col-sm-4 col-form-label">JENIS KELAMIN</label>
                                                <input type="text" class="form-control" name="jk" id="jk" value="<?= $jk; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="tgl_lahir" class="col-sm-4 col-form-label">TANGGAL LAHIR</label>
                                                <input type="text" class="form-control" name="tgl_lahir" id="tgl_lahir" value="<?= $tgl_lahir; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="department" class="col-sm-4 col-form-label">DEPARTMENT</label>
                                                <input type="text" class="form-control" name="department" id="department" value="<?= $posisi; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="input-group col-sm-8">
                                                <label for="plant" class="col-sm-4 col-form-label">PLANT</label>
                                                <input type="text" class="form-control" name="plant" id="plant" value="<?= $plant; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="float-end py-2">
                                            <button type="button" class="btn btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalInputHasilLab">
                                                <i class='fas fa-plus-circle'></i> Input Hasil Lab
                                            </button>
                                            <a class="btn btn-info fw-bold mx-2" href="<?= base_url('home/rekamMedis/') . $row->id_share  ?>">Halaman Rekam Medis <i class="fas fa-chevron-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal Informasi Data Karyawan -->
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Modal Input Hasil Lab START-->
    <div class="modal fade" id="modalInputHasilLab" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">INPUT HASIL PEMERIKSAAN LABORATORIUM</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('home/inputHasilLab/' . $id); ?>" method="post">
                        <div class="col mb-3">
                            <label for="ketHasilLab" class="form-label control-label">Keterangan Hasil Laboratorium</label>
                            <input type="text" name="ketHasilLab" id="ketHasilLab" class="form-control" placeholder="Keterangan Hasil Pemeriksaan Laboratorium">
                        </div>
                        <div class="col mb-3">
                            <label for="foto" class="form-label control-label">Foto Karyawan</label>
                            <input type="file" class="form-control" name="fotoKaryawan" id="fotoKaryawan" accept="image/*">
                        </div>
                        <div class="col mb-3">
                            <label for="imagePreview" class="form-label control-label">Preview Foto</label>
                            <img id="imagePreview" src="#" class="form-control" alt="Preview Gambar" style="max-width: 200px; max-height: 200px;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Input Hasil Lab END-->
</div>

<script>
    $(document).ready(function() {
        // Ketika Modal 2 ditutup
        $('#modalInputHasilLab').on('hidden.bs.modal', function() {
            // Tampilkan kembali Modal 1
            $('#dataKaryawan-<?= $id; ?>').modal('show');
        });

        // Saat formulir di Modal 2 disubmit
        $('#modalInputHasilLab form').submit(function(e) {
            e.preventDefault(); // Mencegah pengiriman formulir standar

            // Mengambil data formulir
            var formData = $(this).serialize();

            // Lakukan logika pengiriman formulir menggunakan AJAX
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url('modal/processForm'); ?>', // URL untuk pengiriman formulir
                data: formData,
                success: function(response) {
                    // Proses respons dari pengiriman formulir di sini (jika diperlukan)

                    // Tutup Modal 2
                    $('#modalInputHasilLab').modal('hide');
                },
                error: function(err) {
                    // Penanganan kesalahan jika ada
                    console.error(err);
                }
            });
        });
    });
</script>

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

<!-- script pemanggilan flatpickr untuk kolom tgl_lahir start -->
<script>
    flatpickr("#tgl_lahir", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<!-- script pemanggilan flatpickr untuk kolom tgl_lahir end -->
<!-- script pemanggilan data tables start -->
<script>
    $(document).ready(function() {
        $("#tbl_inputDataKaryawan").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
</script>

<!-- script pemanggilan data tables end -->
</body>

</html>