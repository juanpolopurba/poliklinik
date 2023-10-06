<div class="container-fluid px-5">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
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
                        <button type="button" class="btn btn-success tombolTambahData text-center fw-bold" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                            <i class='fas fa-plus-circle'></i> Tambah Data
                        </button>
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
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Posisi</th>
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
                    <td class="text-center">
                        <a href="<?= base_url('/home/dataUserEditmpp/') ?><?= $row->id_share ?>" class="btn btn-sm btn-success fw-bold"><i class="fas fa-edit"></i></a>
                        <a onclick="deleteResult('<?= base_url('home/deleteDataUsermpp/') ?><?= $row->id_share ?>');" class="btn btn-sm btn-danger fw-bold"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

</div>


<!-- Start Modal Tambah Data Karyawan-->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class=" modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Data Karyawan</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formUser" action="<?= base_url('/home/dataUsermpp') ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="plant" id="plant" value="<?= $login['plant_id'] ?>">
                    <input type="hidden" name="created_by" class="form-control" id="created_by" value="<?= $login['username'] ?>" readonly>
                    <div class="row">
                        <!-- Start Left Form -->
                        <div class="col-md mx-5">
                            <div>
                                <span class="h2">Tambah Data Karyawan | </span>
                                <span class="h5"><?= date("d-m-Y,h:i:s") ?></span>
                                <hr>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="id_share" class="form-label control-label">ID SHARE</label>
                                        <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off">
                                        <input type="hidden" name="created_by" value="<?= $login['username']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="namaKaryawan" class="form-label control-label">Nama Karyawan</label>
                                        <input type="text" name="namaKaryawan" class="form-control" id="namaKaryawan" autocomplete="off">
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
                                        <input type="text" name="plant" class="form-control" id="plant" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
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
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="col d-flex justify-content-center">
                            <div class=" d-flex-2">
                                <a class="btn btn-info fw-bold mx-2"><i class="fas fa-user"></i> <?= $login['username']; ?></a>
                            </div>
                        </div>
                        <div class="col d-flex justify-content-center d-flex">
                            <a class="btn btn-danger fw-bold mx-2" data-bs-dismiss="modal"><i class="fas fa-times"></i> Tutup</a>
                            <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);"><i class='fas fa-plus-circle'></i> Tambah
                                Data</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Tambah Data Karyawan -->

<script>
    flatpickr("#tgl_lahir", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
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
</body>

</html>