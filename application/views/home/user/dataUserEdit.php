<?php
unset($_SESSION['trxId']);


?>
<?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $title ?></title>
        <link rel="icon" href="<?= base_url() . "assets/icon.png" ?>" type="image/gif">

        <!-- Start DataTables -->
        <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/jquery.dataTables.min.css') ?>">
        <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/buttons.dataTables.min.css') ?>">
        <link rel="stylesheet" href="<?= base_url('/assets/datatables/css/style.css') ?>">
        <script src="<?= base_url('/assets/datatables/js/jquery-3.5.1.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/dataTables.buttons.min.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/jszip.min.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/pdfmake.min.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/vfs_fonts.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/buttons.html5.min.js') ?>"></script>
        <script src="<?= base_url('/assets/datatables/js/buttons.print.min.js') ?>"></script>
        <!-- End DataTables -->

        <!-- Start sweetalert -->
        <script src="<?= base_url('/assets/sweetalert2-11.7.0/sweetalert2.all.min.js') ?>"></script>
        <!-- End sweetalert -->

        <!-- Bootstrap -->
        <link rel="stylesheet" href="<?= base_url('/assets/bootstrap-5.2.3/css/bootstrap.min.css') ?>">
        <script src="<?= base_url('/assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js') ?>"></script>
        <!-- Bootstrap -->

        <!-- Start FontAwesome -->
        <link rel="stylesheet" href="<?= base_url('/assets/fontawesome-v4/css/all.min.css') ?>">
        <!-- End FontAwesome -->

        <script src="<?= base_url('/assets/js/script.js') ?>"></script>
    </head>

    <body class="py-5">
        <?php echo $this->session->flashdata('message') ?>
        <?php echo validation_errors(); ?>
        <div class="container-sm mt-5">
            <div class="text-center mb-5">
                <h1 class="fw-bold"><?= $title ?></h1>
            </div>
            <?php foreach ($getDataUserById as $row) : ?>
                <form id="formUser" action="<?= base_url() . 'home/dataUserEditAction' ?>" method="post" enctype="multipart/form-data">
                    <div class="container-md">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="plant_id" class="form-label">Plant ID</label>
                                    <select class="form-select" name="plant_id" id="plant_id">
                                        <option <?= $row->plant_id == 'CITEUREUP' ? 'selected' : 'disabled' ?> value="CITEUREUP">
                                            CITEUREUP
                                        </option>
                                        <option <?= $row->plant_id == 'CIHERANG' ? 'selected' : 'disabled' ?> value="CIHERANG">
                                            CIHERANG
                                        </option>
                                        <option <?= $row->plant_id == 'SENTUL' ? 'selected' : 'disabled' ?> value="SENTUL">
                                            SENTUL
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="idShare" class="form-label">ID SHARE</label>
                                    <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="text" class="form-control" name="idShare" id="idShare" value="<?= $row->idShare ?>">
                                    <input type="hidden" class="form-control" name="nikLama" id="nikLama" value="<?= $row->idShare ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="text" class="form-control" name="nama" id="nama" value="<?= $row->nama ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="text" class="form-control" name="username" id="username" value="<?= $row->username ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="password" class="form-control" name="password" id="password" value="<?= $row->password ?>">
                                        <button class="btn btn-dark btn-outline-secondary" onclick="password_show_hide();" type="button"><i class="fas fa-eye text-white" id="show_eye"></i>
                                            <i class="fas fa-eye-slash d-none" id="hide_eye"></i></button>
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <label for="department" class="form-label">Department</label>
                                    <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="text" class="form-control" name="department" id="department" value="<?= $row->department ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="roleId" class="form-label">ROLE ID</label>
                                    <select class="form-select" name="roleId" id="roleId">
                                        <option <?= $row->roleId == 'DOKTER' ? 'selected' : '' ?> value="DOKTER">
                                            DOKTER
                                        </option>
                                        <option <?= $row->roleId == 'ADMIN' ? 'selected' : '' ?> value="ADMIN">
                                            ADMIN
                                        </option>
                                        <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                                            <option <?= $row->roleId == 'SUPERUSER' ? 'selected' : '' ?> value="SUPERUSER">
                                                SUPERUSER
                                            </option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="posisi" class="form-label">Posisi</label>
                                    <input <?= $login['username'] == $row->username ? 'disabled' : '' ?> type="text" class="form-control" name="posisi" id="posisi" value="<?= $row->posisi ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">Status</label>
                                    <select class="form-select" name="is_active" id="is_active">
                                        <option <?= $row->is_active == '1' ? 'selected' : '' ?> value="1">Aktif</option>
                                        <option <?= $row->is_active == '0' ? 'selected' : '' ?> value="0">Nonaktif</option>

                                    </select>
                                </div>
                            </div>
                            <div class="float-end py-2">
                                <?php if ($login['username'] == $row->username) : ?>

                                    <a class="float-end btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home/dataUser' ?>"><i class="fas fa-times"></i> Kembali</a>
                                <?php else : ?>
                                    <button type="submit" class="float-end btn btn-success fw-bold" onclick="submitResultUser(event);">
                                        <i class='fas fa-plus-circle'></i> Ubah Data</button>
                                    <a class="float-end btn btn-danger fw-bold mx-2" href="<?= base_url() . 'home/dataUser' ?>"><i class="fas fa-times"></i> Batal</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>

        </div>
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
    </body>

    </html>
<?php else : ?>
    <?php
    header('Location: ' . base_url() . 'home');
    ?>
<?php endif; ?>