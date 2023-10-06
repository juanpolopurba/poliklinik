    <div class="px-4 container-fluid">
        <div class="py-0 d-inline">
            <div class="row mb-3 justify-content-center">
                <div class="col">
                </div>
                <div class="col-lg-3">
                    <div class="card title-data border-0    ">
                        <div class="card-header bg-white">
                            <h1 class="text-center">DATA PASIEN</h1>
                        </div>
                        <div class="card-footer d-flex justify-content-center bg-white">
                            <a href="<?= base_url('/home') ?>" class="mx-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
                                    <i class="fa fa-retweet"></i> Refresh
                                </button></a>
                            <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                                <a type="button" class="btn btn-success tombolTambahData text-center fw-bold mb-3" href="<?= base_url('home/inputDataPasien'); ?>">
                                    <i class='fas fa-plus-circle'></i> Input Data Pasien
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col">
                </div>
            </div>
        </div>

        <?php echo $this->session->flashdata('message') ?>
        <?php echo validation_errors(); ?>
        <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_inputDataPasien" border="1">
            <thead>
                <tr>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NIK</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Departemen</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Tanggal Berobat</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Status</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($queryPasienTbl as $pasien) :
                ?>
                    <input type="hidden" name="idPasien" value="<?= $pasien->idPasien; ?>">
                    <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                    <tr>
                        <td>
                            <?php echo $i++ ?>
                        </td>

                        <td>
                            <?php echo $pasien->id_share ?>
                        </td>
                        <td>
                            <?php echo $pasien->nama ?>
                        </td>
                        <td>
                            <?php echo $pasien->posisi ?>
                        </td>
                        <td>
                            <?php echo $pasien->tglRegis ?>

                        </td>
                        <td class="h5">
                            <?php if ($pasien->status == 'Proses') { ?>
                                <button class="btn btn-sm btn-warning fw-bold mb-1">Proses</button>
                            <?php } else { ?>
                                <button class="btn btn-sm btn-success fw-bold mb-1">Selesai Pemeriksaan</button>
                            <?php } ?>
                            <?php if ($pasien->diagnosa == 'Y') { ?>
                                <button class="btn btn-sm btn-info fw-bold mb-1">Diagnosa <i class="fas fa-check"></i> </button>
                            <?php } else { ?>
                                <button class="btn btn-sm btn-danger fw-bold mb-1">Diagnosa <i class="fas fa-times"></i> </button>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>
                                <!-- Button Triger Modal Data Pasien Start -->
                                <button type="button" class="btn btn-sm btn-primary fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $pasien->trxId; ?>">
                                    <i class="fa fa-user"></i> Data Pasien
                                </button>
                                <!-- Button Triger Modal Edit Data Pasien Start-->
                                <a href="<?= base_url('home/editDataPasien/') ?><?= $pasien->idPasien; ?>" class="btn btn-sm btn-secondary fw-bold mb-1"><i class="fa fa-edit"></i> Ubah Data</a>
                                <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/pasienDelete/') ?><?= $pasien->idPasien ?>');"><i class="fa fa-trash"></i> Hapus</a>
                            <?php } elseif ($login['roleId'] == 'DOKTER') { ?>
                                <a href="<?= base_url('home/inputDiagnosa/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-file-medical"></i> Diagnosa & Resep</a>
                                <!-- <a href="<?= base_url('home/inputResep/' . $pasien->trxId); ?>" class="btn btn-sm btn-secondary fw-bold mb-1">
                                    <i class="fas fa-file-medical"></i> Data Resep
                                </a> -->
                                <a href="<?= base_url('home/tombolProses/' . $pasien->trxId); ?>" class="btn btn-sm btn-success fw-bold mb-1">Selesaikan Pemeriksaan</a>
                            <?php } else { ?>
                                <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                            <?php } ?>
                        </td>
                    </tr>

                    <!-- Static Backdrop Modal Data Resep Obat Start -->
                    <div class="modal fade" id="static<?= $pasien->trxId; ?>resep" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <strong>
                                        <h5 class="modal-title" id="staticBackdropLabel">Data Pasien | <?= $pasien->trxId; ?></h5>
                                    </strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <label for="id_share" class="form-label control-label">ID SHARE</label>
                                                    <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" value="<?= $pasien->id_share ?>" onkeypress='return event.charCode >=48 && event.charCode <=57' readonly>
                                                    <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                                                </div>
                                                <div class=" mb-2">
                                                    <label for="nama" class="form-label control-label">Nama Pasien</label>
                                                    <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off" value="<?= $pasien->nama ?>" readonly>
                                                </div>
                                                <div class=" mb-2">
                                                    <label for="tensi" class="form-label control-label">Tensi Darah</label>
                                                    <input type="text" class="form-control" id="tensi" name="tensi" value="<?= $pasien->tensi_drh ?>">
                                                </div>
                                                <div class="mb-2">
                                                    <label for="KetDiagnosa" class="form-label control-label">Diagnosa</label>
                                                    <textarea type="text" name="KetDiagnosa" class="form-control" id="KetDiagnosa" autocomplete="off" readonly><?= $pasien->KetDiagnosa; ?></textarea>
                                                </div>
                                                <div class=" mb-3">
                                                    <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                                                    <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= $pasien->tglRegis; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                                    <input type="text" name="petugasKlinik" class="form-control" readonly id="petugasKlinik" value="<?= $pasien->created_by ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="terapi" class="form-label">Terapi</label>
                                                    <textarea name="terapi" id="terapi" class="form-control" cols="30" rows="5" placeholder="Masukaan Keterangan Terapi Disini..."></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="terapi" class="form-label">Data Obat</label>
                                                    <textarea name="terapi" id="terapi" class="form-control" cols="30" rows="5" placeholder="Masukaan Keterangan Terapi Disini..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);"><i class="fas fa-plus"></i> Tambah Data Terapi</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Static Backdrop Modal Data Resep Obat End -->

                    <!-- Static Backdrop Modal Data Pasien Start -->
                    <div class="modal fade" id="staticBackdrop<?= $pasien->trxId; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <strong>
                                        <h5 class="modal-title" id="staticBackdropLabel">Data Pasien | <?= $pasien->trxId; ?></h5>
                                    </strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <label for="id_share" class="form-label control-label">ID SHARE</label>
                                                    <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" value="<?= $pasien->id_share ?>" onkeypress='return event.charCode >=48 && event.charCode <=57' readonly>
                                                </div>
                                                <div class=" mb-2">
                                                    <label for="nama" class="form-label control-label">Nama</label>
                                                    <input type="text" name="nama" class="form-control" id="nama" readonly autocomplete="off" value="<?= $pasien->nama ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="umur" class="form-label control-label">Umur</label>
                                                    <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" value="<?= $pasien->umur ?>" onkeypress='return event.charCode >=48 && event.charCode <=57' readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_pria" value="PRIA" <?= ($pasien->Jk == 'PRIA') ? 'checked' : ''; ?> disabled>
                                                        <label class="form-check-label py-2 px-1" for="Jk1">
                                                            PRIA
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_wanita" value="WANITA" <?= ($pasien->Jk == 'WANITA') ? 'checked' : ''; ?> disabled>
                                                        <label class="form-check-label py-2 px-1" for="Jk2">
                                                            WANITA
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="posisi" class="form-label control-label">Departemen</label>
                                                    <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off" value="<?= $pasien->posisi; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="plant" class="form-label control-label">Plant</label>
                                                    <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off" value="<?= $pasien->plant; ?>">
                                                </div>
                                                <div class=" mb-3">
                                                    <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                                                    <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= $pasien->tglRegis; ?>">
                                                </div>
                                                <div class=" mb-3">
                                                    <label for="tensi" class="form-label control-label">Tensi Darah</label>
                                                    <input type="text" class="form-control" id="tensi_drh" name="tensi_drh" value="<?= $pasien->tensi_drh ?>">
                                                </div>
                                                <div class="col">
                                                    <div class="" style="margin-bottom: 45px;">
                                                        <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                                        <input type="text" name="petugasKlinik" class="form-control" readonly id="petugasKlinik" value="<?= $pasien->created_by ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Static Backdrop Modal Data Pasien End -->

                    <!-- Static Backdrop Modal Edit Data Pasien PETUGAS Start -->
                    <div class="modal fade" id="staticBackdrop<?= $pasien->trxId; ?>edit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <strong>
                                        <h5 class="modal-title" id="staticBackdropLabel">Edit Data Pasien | <?= $pasien->trxId; ?></h5>
                                    </strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="<?= base_url('home/updateDataPasien'); ?>" id="formUser">
                                        <div class="row justify-content-md-center">
                                            <div class="col">
                                                <div class="mb-2">
                                                    <label for="id_share" class="form-label control-label">ID SHARE</label>
                                                    <input type="text" name="id_share" class="form-control" id="id_share" autocomplete="off" value="<?= $pasien->id_share ?>" readonly onkeypress='return event.charCode >=48 && event.charCode <=57'>
                                                </div>
                                                <div class=" mb-2">
                                                    <label for="nama" class="form-label control-label">Nama</label>
                                                    <input type="text" name="nama" class="form-control" id="nama" autocomplete="off" value="<?= $pasien->nama ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="umur" class="form-label control-label">Umur</label>
                                                    <input type="text" name="umur" class="form-control" id="umur" autocomplete="off" value="<?= $pasien->umur ?>" onkeypress='return event.charCode >=48 && event.charCode <=57'>
                                                </div>
                                                <div class="mb-2">
                                                    <label for="JenisKel" class="form-label control-label">Jenis Kelamin</label><br>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_pria" value="PRIA" <?= ($pasien->Jk == 'PRIA') ? 'checked' : ''; ?> disabled>
                                                        <label class="form-check-label py-2 px-1" for="Jk1">
                                                            PRIA
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input px-3 pt-3 pb-3" type="radio" name="Jk" id="Jk_wanita" value="WANITA" <?= ($pasien->Jk == 'WANITA') ? 'checked' : ''; ?> disabled>
                                                        <label class="form-check-label py-2 px-1" for="Jk2">
                                                            WANITA
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mb-3">
                                                    <label for="posisi" class="form-label control-label">Departemen</label>
                                                    <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off" value="<?= $pasien->posisi; ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="plant" class="form-label control-label">Plant</label>
                                                    <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off" value="<?= $pasien->plant; ?>" autocomplete="off">
                                                </div>
                                                <div class=" mb-3">
                                                    <label for="tensi_drh" class="form-label control-label">Tensi Darah</label>
                                                    <input type="text" class="form-control" id="tensi_drh" name="tensi_drh" value="<?= $pasien->tensi_drh; ?>" autocomplete="off">
                                                </div>
                                                <div class=" mb-3">
                                                    <label for="shiftId" class="form-label control-label">Tanggal Registrasi</label>
                                                    <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= $pasien->tglRegis; ?>">
                                                </div>
                                                <div class="col">
                                                    <div class="" style="margin-bottom: 45px;">
                                                        <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                                        <input type="text" name="petugasKlinik" class="form-control" id="petugasKlinik" value="<?= $pasien->created_by ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);">Simpan Perubahan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Static Backdrop Modal Edit Data Pasien PETUGAS End -->

                    <!-- Static Backdrop Modal Input Diagnosa Start -->
                    <div class="modal fade" id="staticBackdrop<?= $pasien->trxId; ?>dokter" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <strong>
                                        <h5 class="modal-title" id="staticBackdropLabel">Input Diagnosa | <?= $pasien->trxId; ?><?= $pasien->idPasien; ?></h5>
                                    </strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="<?= base_url('home/addDiagnosa2'); ?>" id="formUser">
                                        <div class="row">
                                            <div class="col">
                                                <div class="mb-2 d-flex align-items-center">
                                                    <div class="col-sm-4">
                                                        <label for="id_share" class="col-form-label">ID SHARE</label>
                                                    </div>
                                                    <div class="col-1 align-items-center">
                                                        <span id="idShareinline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="id_share" class="form-control text-end" aria-describedby="idShareinline" value="<?= $pasien->id_share; ?>" disabled>
                                                        <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                                                        <input type="hidden" name="petugas" value="<?= $login['username']; ?>">
                                                        <input type="hidden" name="idPasien" id="idPasien" value="<?= $pasien->idPasien; ?>">
                                                    </div>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <div class="col-sm-4 align-items-center">
                                                        <label for="nama" class="col-form-label">Nama</label>
                                                    </div>
                                                    <div class="col-1 align-items-center">
                                                        <span id="namainline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="nama" class="form-control text-end" aria-describedby="namainline" value="<?= $pasien->nama; ?>" disabled>
                                                    </div>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <div class="col-sm-4 align-items-center">
                                                        <label for="umur" class="col-form-label">Usia</label>
                                                    </div>
                                                    <div class="col-1">
                                                        <span id="umurinline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="umur" name="umur" class="form-control text-end" aria-describedby="umurinline" value="<?= $pasien->umur; ?>" disabled>
                                                    </div>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <div class="col-sm-4 align-items-center">
                                                        <label for="Jk" class="col-form-label">Jenis Kelamin</label>
                                                    </div>
                                                    <div class="col-1 align-items-center">
                                                        <span id="Jkinline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="Jk" class="form-control text-end" aria-describedby="Jkinline" value="<?= $pasien->Jk; ?>" disabled>
                                                    </div>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <div class="col-sm-4 align-items-center">
                                                        <label for="tensi_drh" class="col-form-label">Tensi Darah</label>
                                                    </div>
                                                    <div class="col-1 align-items-center">
                                                        <span id="Jkinline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="tensi_drh" class="form-control text-end" aria-describedby="Jkinline" value="<?= $pasien->tensi_drh; ?>" disabled>
                                                    </div>
                                                </div>
                                                <div class="mb-2 d-flex">
                                                    <div class="col-sm-4 align-items-center">
                                                        <label for="plant" class="col-form-label">Plant</label>
                                                    </div>
                                                    <div class="col-1 align-items-center">
                                                        <span id="plantinline" class="form-text">
                                                        </span>
                                                    </div>
                                                    <div class="col-auto">
                                                        <input type="text" id="plant" class="form-control text-end" aria-describedby="plantinline" value="<?= $pasien->plant; ?>" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mb-3">
                                                    <label for="keluhan" class="form-label control-label">Keluhan</label>
                                                    <textarea name="keluhan" class="form-control" id="keluhan" rows="3"><?= $pasien->keluhan; ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="diagnosa" class="form-label control-label">Input Diagnosa</label>
                                                    <input type="text" name="diagnosa" class="form-control" id="tag-diagnosa" list="datalistDiagnosa">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="diagnosa" class="form-label control-label">Input Diagnosa 2</label>
                                                    <input type="text" name="diagnosa" class="tagify--outside" id="tag-diagnosa" list="datalistDiagnosa">
                                                </div>
                                            </div>
                                        </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);">Simpan Perubahan</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Static Backdrop Modal Input Diagnosa End -->
                <?php endforeach;
                // foreach $queryPasienTbl 
                ?>
            </tbody>
        </table>
    </div>
    <!-- Tanggal versi faltpick start -->
    <script>
        flatpickr("#tglRegis", {
            dateFormat: "Y-m-d", // Format tanggal yang diinginkan
        });
    </script>
    <!-- Tanggal versi faltpick end -->

    <script>
        $(document).ready(function() {
            $("#tbl_inputDataPasien").DataTable({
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