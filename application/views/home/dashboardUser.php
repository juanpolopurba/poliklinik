<div class="container-fluid px-4 py-4">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors();
    if (isset($strDiagnosa)) {
        var_dump($strDiagnosa);
    }
    ?>
    <div class="accordion" id="accordionPanelsStayOpenExample">
        <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                    <h2 class="text-center">ANTRIAN PASIEN</h2>
                </button>
            </h2>
            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                <div class="accordion-body">
                    <div class="row mb-3 justify-content-center">
                        <div class="col">
                            <a href="<?= base_url('home/dashboardUser') ?>" class="mx-1"><button type="button" class="btn btn-primary text-center fw-bold">
                                    <i class="fa fa-retweet"></i> Refresh
                                </button></a>
                        </div>
                        <div class="col-auto">

                        </div>
                        <div class="col text-end">
                            <a href="<?= base_url('home/inputDataBerobatLuar'); ?>" class="btn btn-success mb-1 fw-bold"><i class='fas fa-plus-circle'></i> Input Data Berobat Luar</a>
                            <a href="<?= base_url('home/inputDataPasien'); ?>"><button type="button" class="btn btn-success text-center fw-bold mb-1">
                                    <i class='fas fa-plus-circle'></i> Input Data Pasien
                                </button>
                            </a>
                        </div>
                    </div>

                    <div class="col col-sm-auto pe-1 table-responsive">
                        <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_inputDataPasien" border="1">
                            <thead>
                                <tr>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NIK</th>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Departemen</th>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Tanggal Berobat</th>
                                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Dokter</th>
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
                                    <?php if ($pasien->status == 'Proses' || $pasien->status == 'Selesai Pemeriksaan') : ?>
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
                                                Dr. <?php echo $pasien->dokNama ?>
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
                                                    <?php endif; //endif button edit dan hapus pasien 
                                                    ?>
                                                    <!-- Percabangan : pasien telah didiagnosa atau belum END -->

                                                <?php } elseif ($login['roleId'] == 'DOKTER') { ?>

                                                    <!-- percabangan : status pasien = selesai pengobatan -->
                                                    <?php if ($pasien->status == 'Selesai Pengobatan') : ?>
                                                        <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>
                                                    <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                                        <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>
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
                                                                    <input type="text" name="dokterKlinik" class="form-control" readonly id="dokterKlinik" value="<?= $pasien->dokNama ?>" readonly>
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

                </div>
            </div>
        </div>
        <div class="accordion-item">
            <div class="">
                <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                        <h4>TOP 10 DIAGNOSA & GRAFIK DATA PASIEN</h4>
                    </button>
                </h2>
            </div>
            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
                <div class="accordion-body">
                    <div class="col-lg-3 col-sm-auto table-responsive">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">TOP 10 DIAGNOSA </h5>
                                <div class="top-ten-diagnosis">
                                    <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_topTen" border="1">
                                        <thead>
                                            <tr>
                                                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                                                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Diagnosa</th>
                                                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Jumlah Terdiagnosa</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1;
                                            foreach ($top_diagnosa as $diag) : ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>
                                                    <td><?= $diag->diagnosis; ?></td>
                                                    <td><?= $diag->total; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-sm-auto">

                    </div>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                    Accordion Item #3
                </button>
            </h2>
            <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
                <div class="accordion-body">
                    <strong>This is the third item's accordion body.</strong> It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the <code>.accordion-body</code>, though the transition does limit overflow.
                </div>
            </div>
        </div>
    </div>

</div>
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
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