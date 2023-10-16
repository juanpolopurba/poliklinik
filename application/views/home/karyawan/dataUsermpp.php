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
                        <a href="<?= base_url('/home') ?>" class="me-1"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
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
            foreach ($queryAllKaryawan as $row) : ?>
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
                        <a onclick="deleteResult('<?= base_url('home/deleteDataUsermpp/') ?><?= $row->id_share ?>');" class="btn btn-sm btn-danger fw-bold"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                <!-- Start Modal Tambah Data Karyawan-->
                <div class="modal fade" id="dataKaryawan-<?= $row->id_share; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class=" modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabel">Tambah Data Karyawan | <?= date('Y-m-d H:i:s'); ?></h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <!-- menampilkan foto karyawan -->
                                    <div class="col-md-4">
                                        <img src="<?= base_url() . '/foto-karyawan/' . $row->fotoKaryawan ?> " class="card-img-top">
                                    </div>
                                    <!-- menampilkan keterangan karyawan -->
                                    <div class="col-md-8">
                                        <div class="row mb-1">
                                            <label for="id_share" class="col-sm-4 col-form-label">ID SHARE</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="id_share" value="<?= $row->id_share; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label for="namaKaryawan" class="col-sm-4 col-form-label">NAMA</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="namaKaryawan" value="<?= $row->namaKaryawan; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label for="jk" class="col-sm-4 col-form-label">JENIS KELAMIN</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="jk" value="<?= $row->jk; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label for="tgl_lahir" class="col-sm-4 col-form-label">TANGGAL LAHIR</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="tgl_lahir" value="<?= $row->tgl_lahir; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label for="department" class="col-sm-4 col-form-label">DEPARTMENT</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="department" value="<?= $row->posisi; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label for="plant" class="col-sm-4 col-form-label">PLANT</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="plant" value="<?= $row->plant; ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal Tambah Data Karyawan -->
            <?php endforeach; ?>
        </tbody>
    </table>

</div>


<script>
    function previewImage(input) {
        var input = document.getElementById('foto');
        var imagePreview = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#fotoKaryawan').attr('src', e.target.result);
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            imagePreview.src = "#"; // Reset the image source if no file is selected
        }
    }

    $('#imagePreview').change(function() {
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