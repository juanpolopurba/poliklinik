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
                        <a href="<?= base_url('/home/dataPasien') ?>" class="mx-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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
    <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_pasien" border="1">
        <thead>
            <tr>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NO</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">ID SHARE</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NAMA</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">DEPARTEMEN</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">TANGGAL BEROBAT</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">STATUS</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($queryPasienTbl as $pasien) :
                if ($pasien->status == 'Selesai Pengobatan' || $pasien->status == 'Selesai Pemeriksaan') :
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
                        <td>
                            <!-- Percabangan status keterangan pasien START -->
                            <?php if ($pasien->diagnosa == 'Y') : ?>
                                <button class="btn btn-sm btn-info fw-bold mb-1">Diagnosa & Resep <i class="fas fa-check"></i> </button>
                            <?php else : ?>
                                <button class="btn btn-sm btn-danger fw-bold mb-1">Diagnosa & Resep <i class="fas fa-times"></i> </button>
                            <?php endif; ?>
                            <!-- Percabangan status keterangan pasien END -->

                            <!-- Percabangan status keterangan pasien START -->
                            <?php if ($pasien->suratSakit == 'Y') : ?>
                                <button class="btn btn-sm btn-info fw-bold mb-1">Surat Sakit <i class="fas fa-check"></i> </button>
                            <?php else : ?>
                                <button class="btn btn-sm btn-danger fw-bold mb-1">Surat Sakit <i class="fas fa-times"></i> </button>
                            <?php endif; ?>
                            <!-- Percabangan status keterangan pasien END -->

                            <!-- Percabangan status keterangan pasien START -->
                            <?php if ($pasien->suratRujuk == 'Y') : ?>
                                <button class="btn btn-sm btn-info fw-bold mb-1">Surat Rujuk <i class="fas fa-check"></i> </button>
                            <?php else : ?>
                                <button class="btn btn-sm btn-danger fw-bold mb-1">Surat Rujuk <i class="fas fa-times"></i> </button>
                            <?php endif; ?>
                            <!-- Percabangan status keterangan pasien END -->
                        </td>
                        <td>
                            <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>
                                <!-- Button Triger Modal Data Pasien Start -->
                                <button type="button" class="btn btn-sm btn-primary fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $pasien->trxId; ?>">
                                    <i class="fa fa-user"></i> Data Pasien
                                </button>
                                <?php if ($pasien->diagnosa !== 'Y') : ?>
                                    <!-- Button Triger Modal Edit Data Pasien Start-->
                                    <a href="<?= base_url('home/editDataPasien/') ?><?= $pasien->idPasien; ?>" class="btn btn-sm btn-secondary fw-bold mb-1"><i class="fa fa-edit"></i> Ubah Data</a>
                                    <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/pasienDelete/') ?><?= $pasien->idPasien ?>');"><i class="fa fa-trash"></i> Hapus</a>
                                <?php endif; //endif button edit dan hapus pasien 
                                ?>
                            <?php } elseif ($login['roleId'] == 'DOKTER') { ?>
                                <button type="button" class="btn btn-sm btn-primary fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $pasien->trxId; ?>">
                                    <i class="fa fa-user"></i> Data Pasien
                                </button>
                            <?php } else { ?>
                                <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php endif; ?>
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
                                        <div class="col-md-6">
                                            <label for="ketDiagnosa">Keterangan Diagnosa</label>
                                            <textarea name="ketDiagnosa" id="ketDiagnosa" cols="30" rows="10"></textarea>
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
            <?php endforeach; //endforeach queryPasienTbl 
            ?>
        </tbody>
    </table>
</div>
<script>
    // Start DataTables Detail
    $(document).ready(function() {
        $("#tbl_pasien").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
    // End DataTables Detail
</script>

</body>

</html>