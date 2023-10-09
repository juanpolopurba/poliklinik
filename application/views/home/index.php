    <div class="container-fluid px-4 py-4">
        <div class="py-0 d-inline">
            <div class="row mb-3 justify-content-center">
                <div class="col">
                </div>
                <div class="col-lg-4">
                    <div class="card title-data border-0">
                        <div class="card-header bg-white">
                            <h1 class="text-center">ANTRIAN PASIEN</h1>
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
                $hariIni = date("Y-m-d");
                foreach ($queryPasienTbl as $pasien) : ?>

                    <!-- IF sortir pasien berdasarkan tglRegis untuk pembuatan tabel antrian -->
                    <?php if ($pasien->tglRegis == $hariIni) : ?>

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
                                <?php if ($pasien->status == 'Proses') : ?>
                                    <button class="btn btn-sm btn-warning fw-bold mb-1">Proses</button>
                                <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                    <button class="btn btn-sm btn-success fw-bold mb-1"><?= $pasien->status; ?></button>
                                <?php else : ?>
                                    <button class="btn btn-sm btn-info fw-bold mb-1"><?= $pasien->status; ?> <i class="fas fa-check"></i> </button>
                                <?php endif; //endif button status pasien 
                                ?>
                                <?php if ($pasien->diagnosa == 'Y') { ?>
                                    <button class="btn btn-sm btn-info fw-bold mb-1">Diagnosa <i class="fas fa-check"></i> </button>
                                <?php } else { ?>
                                    <button class="btn btn-sm btn-danger fw-bold mb-1">Diagnosa <i class="fas fa-times"></i> </button>
                                <?php } ?>
                            </td>
                            <td>
                                <!-- Percabangan : role id user = dokter/admin START-->
                                <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>

                                    <!-- Button Triger Modal Data Pasien Start -->
                                    <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>

                                    <!-- Percabangan : pasien telah didiagnosa atau belum START -->
                                    <?php if ($pasien->diagnosa !== 'Y') : ?>
                                        <!-- Button Triger Modal Edit Data Pasien Start-->
                                        <a href="<?= base_url('home/editDataPasien/') ?><?= $pasien->idPasien; ?>" class="btn btn-sm btn-secondary fw-bold mb-1"><i class="fa fa-edit"></i> Ubah Data</a>
                                        <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/pasienDelete/') ?><?= $pasien->idPasien ?>');"><i class="fa fa-trash"></i> Hapus</a>
                                    <?php elseif ($pasien->status !== 'Selesai Pengobatan') : ?>
                                        <a href="<?= base_url('home/tombolSelesai/' . $pasien->trxId); ?>" class="btn btn-sm btn-success fw-bold mb-1">Selesaikan Pengobatan</a>
                                    <?php endif; //endif button edit dan hapus pasien 
                                    ?>
                                    <!-- Percabangan : pasien telah didiagnosa atau belum END -->

                                <?php } elseif ($login['roleId'] == 'DOKTER') { ?>

                                    <!-- percabangan : status pasien = selesai pengobatan -->
                                    <?php if ($pasien->status == 'Selesai Pengobatan') : ?>
                                        <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>
                                    <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                        <a href="<?= base_url('home/inputDiagnosa/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-file-medical"></i> Diagnosa & Resep</a>
                                    <?php else : ?>
                                        <a href="<?= base_url('home/inputDiagnosa/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-file-medical"></i> Diagnosa & Resep</a>
                                        <a href="<?= base_url('home/tombolProses/' . $pasien->trxId); ?>" class="btn btn-sm btn-success fw-bold mb-1">Selesaikan Pemeriksaan</a>
                                    <?php endif; //endif status = selesai pengobatan 
                                    ?>
                                    <!-- percabangan : status pasien = selesai pengobatan -->

                                <?php } else { ?>
                                    <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                                <?php } //endif role id = dokter/admin 
                                ?>
                                <!-- Percabangan : role id user = dokter/admin END-->
                            </td>
                        </tr>
                    <?php endif;
                    ?>
                    <!-- Endif sortir pasien berdasarkan tglRegis untuk pembuatan tabel antrian -->

                    <!-- Static Backdrop Modal Data Pasien Start -->
                    <div class="modal fade" id="dataPasien<?= $pasien->trxId; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <div class="col-5">
                                        <strong>
                                            <h5 class="modal-title" id="staticBackdropLabel">DATA PASIEN</h5>
                                        </strong>
                                    </div>
                                    <div class="col-4 text-end">
                                        <?php if ($pasien->status == 'Selesai Pengobatan') : ?>
                                            <button type="button" class="btn btn-info fw-bold" data-bs-dismiss="modal"><?= $pasien->status; ?></button>
                                        <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                            <button type="button" class="btn btn-warning fw-bold" data-bs-dismiss="modal"><?= $pasien->status; ?></button>
                                        <?php else : ?>
                                            <button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">PROSES</button>
                                        <?php endif; ?>
                                    </div>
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
                                                    <input type="text" class="form-control" name="JenisKel" id="Jk" value="<?= $pasien->Jk; ?>" readonly>
                                                </div>
                                                <div class=" mb-2">
                                                    <label for="tglRegis" class="form-label control-label">Tanggal Registrasi</label>
                                                    <input type="text" class="form-control" id="tglRegis" name="tglRegis" value="<?= $pasien->tglRegis; ?>" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <label for="posisi" class="form-label control-label">Departemen</label>
                                                    <input type="text" name="posisi" class="form-control" id="posisi" readonly autocomplete="off" value="<?= $pasien->posisi; ?>">
                                                </div>
                                                <div class="mb-2">
                                                    <label for="plant" class="form-label control-label">Plant</label>
                                                    <input type="text" name="plant" class="form-control" id="plant" readonly autocomplete="off" value="<?= $pasien->plant; ?>">
                                                </div>
                                                <div class="mb-2">
                                                    <label for="tensi" class="form-label control-label">Tensi Darah</label>
                                                    <input type="text" class="form-control" id="tensi_drh" name="tensi_drh" value="<?= $pasien->tensi_drh ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                                    <input type="text" name="petugasKlinik" class="form-control" readonly id="petugasKlinik" value="<?= $pasien->created_by ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label for=" dokterKlinik" class="form-label control-label">Dokter Poliklinik</label>
                                                    <input type="text" name="dokterKlinik" class="form-control" readonly id="dokterKlinik" value="<?= $pasien->created_by ?>" readonly>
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