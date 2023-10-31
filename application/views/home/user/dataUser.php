<?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
    <div class="container-fluid px-5">
        <div class="py-0 d-inline">
            <div class="row mb-3 justify-content-center">
                <div class="col">
                </div>
                <div class="col-lg-4">
                    <div class="card title-data border-0">
                        <div class="card-header bg-white">
                            <h1 class="text-center">DATA PETUGAS</h1>
                        </div>

                        <div class="card-footer d-flex justify-content-center bg-white">
                            <a href="<?= base_url('home/dashboardUser') ?>" class="me-1"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                    <i class="fa fa-arrow-alt-circle-left"></i> Kembali
                                </button></a>
                            <button type="button" class="btn btn-success tombolTambahData text-center fw-bold" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                <i class='fas fa-plus-circle'></i> Tambah Data
                            </button>
                            <a href="<?= base_url('/home/dataUser') ?>" class="ms-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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

        <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_user">
            <thead>
                <tr>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Status</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">ID SHARE</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Username</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Department</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Posisi</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Role</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $count = 1;
                foreach ($tbl_user as $row) : ?>
                    <?php if ($row->plant_id == $login['plant_id']) : ?>
                        <tr class="align-middle">
                            <td class="text-center"><?= $count++ ?></td>
                            <td class="h5 text-center">
                                <span class=" <?= $row->is_active == '1' ? 'badge text-bg-success' : 'badge text-bg-warning' ?>">
                                    <?= $row->is_active == '1' ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="text-center"><?= $row->idShare ?></td>
                            <td class="text-center"><?= $row->nama ?></td>
                            <td class="text-center"><?= $row->username ?></td>
                            <td class="text-center"><?= $row->department ?></td>
                            <td class="text-center"><?= $row->posisi ?></td>
                            <td class="text-center"><?= $row->roleId ?></td>


                            <td class="text-center">
                                <?php if ($login['username'] == $row->username) : ?>
                                    <a href="<?= base_url('/home/dataUserEdit/') ?><?= $row->idShare ?>" class="btn btn-sm btn-dark"><i class="fas fa-eye"></i></a>
                                <?php else : ?>
                                    <a href="<?= base_url('/home/dataUserEdit/') ?><?= $row->idShare ?>" class="btn btn-sm btn-success"><i class="fas fa-edit"></i></a>
                                    <a onclick="deleteResult('<?= base_url('/home/deleteDataUser/') ?><?= $row->idShare ?>');" class="btn btn-sm btn-danger fw-bold"><i class="fa fa-trash"></i></a>
                                <?php endif; ?>
                            </td>


                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>


    <!-- Start Modal Tambah Data Petugas -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class=" modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Data Petugas</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formUser" action="<?= base_url('/home/dataUser') ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="is_active" id="is_active" value="1">
                        <input type="hidden" name="plant_id" id="plant_id" value="<?= $login['plant_id'] ?>">
                        <div class="row">
                            <!-- Start Left Form -->
                            <div class="col-md mx-5">
                                <div>
                                    <span class="h2">Tambah Data Petugas | </span>
                                    <span class="h5"><?= date("d-m-Y,h:i:s") ?></span>
                                    <hr>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="roleId" class="form-label control-label">ROLE
                                            </label>
                                            <select class="form-select" name="roleId">
                                                <option value="">Pilih Role</option>
                                                <option value="ADMIN">ADMIN</option>
                                                <option value="DOKTER">DOKTER</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="idShare" class="form-label control-label">ID SHARE</label>
                                            <input type="text" name="idShare" class="form-control" id="idShare" autocomplete="off">

                                        </div>
                                        <div class="mb-3">
                                            <label for="nama" class="form-label control-label">Nama</label>
                                            <input type="text" name="nama" class="form-control" id="nama" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="plant" class="form-label control-label">Plant</label>
                                            <input type="text" name="plant" class="form-control" id="plant" autocomplete="off" value="<?= $login['plant_id']; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="username" class="form-label control-label">Username</label>
                                            <input type="text" name="username" class="form-control" id="username" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" name="password" id="password" autocomplete="off">
                                                <button class="btn btn-dark btn-outline-secondary" onclick="password_show_hide();" type="button"><i class="fas fa-eye text-white" id="show_eye"></i>
                                                    <i class="fas fa-eye-slash d-none" id="hide_eye"></i></button>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="posisi" class="form-label control-label">Posisi</label>
                                            <input type="text" name="posisi" class="form-control" id="posisi" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="department" class="form-label control-label">Departemen</label>
                                            <input type="text" name="department" class="form-control" id="department" autocomplete="off">
                                        </div>
                                    </div>

                                </div>
                                <div class="float-end mt-3">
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
    <!-- End Modal Tambah Data-->

    <script>
        function password_show_hide() {
            var x = document.getElementById("password");
            var show_eye = document.getElementById("show_eye");
            var hide_eye = document.getElementById("hide_eye");
            hide_eye.classList.remove("d-none");
            if (x.type === "password") {
                x.type = "text";
                show_eye.style.display = "none";
                hide_eye.style.display = "block";
            } else {
                x.type = "password";
                show_eye.style.display = "block";
                hide_eye.style.display = "none";
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            $("#tbl_user").DataTable({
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
<?php else : ?>
    <?php
    header('Location: ' . base_url() . 'home');
    ?>
<?php endif; ?>