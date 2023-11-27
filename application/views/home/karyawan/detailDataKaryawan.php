<div class="container-fluid d-flex">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="col-sm-auto col-lg-7 mx-1 me-1 px-0 my-3">
        <div class="card border border-success">
            <?php foreach ($karyawan as $kry) :
                $idShare = $kry->id_share;
            ?>
                <div class="card-header bg-secondary fw-bold text-center border border-success">
                    <div class="row justify-content-center">
                        <div class="col-1 text-start">
                            <a href="<?= base_url('home/dataUsermpp'); ?>" class="btn btn-warning btn-sm fw-bold">Kembali</a>
                        </div>
                        <div class="col-11 justify-content-center align-items-center">
                            <h5>DETAIL DATA KARYAWAN</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4" id="colFotoKaryawan">
                            <img src="<?= base_url('foto-karyawan/') . $fotoKaryawan; ?>" style="width: 100%; height: 100%;" alt="Foto Pasien">
                        </div>
                        <div class="col-8 ps-0">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
                                    <tr>
                                        <td>ID SHARE</td>
                                        <td class="text-end"><?= $kry->id_share; ?></td>
                                    </tr>
                                    <tr>
                                        <td>NAMA</td>
                                        <td class="text-end"><?= $kry->namaKaryawan; ?></td>
                                    </tr>
                                    <tr>
                                        <td>USIA</td>
                                        <td class="text-end"><?= $kry->umur; ?></td>
                                    </tr>
                                    <tr>
                                        <td>JENIS KELAMIN</td>
                                        <td class="text-end"><?= $kry->jk; ?></td>
                                    </tr>
                                    <tr>
                                        <td>DEPARTEMEN</td>
                                        <td class="text-end"><?= $kry->posisi; ?></td>
                                    </tr>

                                    <tr>
                                        <td>PLANT</td>
                                        <td class="text-end"><?= $kry->plant; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="card-header text-center bg-secondary border border-success">
                <b>REKAM MEDIS</b>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <?php if (empty($rekamMedis)) : ?>
                        <table class="table custom-table table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col" class="no-sort text-center align-middle bg-light">ID Share</th>
                                    <th scope="col" class="col-2 no-sort text-center align-middle bg-light">Nama</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Usia</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Jenis Kelamin</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Departemen</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Plant</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Tanggal Berobat</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td colspan="8">
                                        <h4><i>TIDAK ADA DATA REKAM MEDIS</i></h4>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <table class="table custom-table table-hover" id="tbl_RekamMedis">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col" class="no-sort text-center align-middle bg-light">ID Share</th>
                                    <th scope="col" class="col-2 no-sort text-center align-middle bg-light">Nama</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Usia</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Jenis Kelamin</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Departemen</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Plant</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Tanggal Berobat</th>
                                    <th scope="col" class="no-sort text-center align-middle bg-light">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rekamMedis as $rm) : ?>
                                    <?php if ($rm->status == 'Selesai Pengobatan') : ?>
                                        <tr class="text-center">
                                            <td><?= $rm->id_share; ?></td>
                                            <td><?= $rm->nama; ?></td>
                                            <td><?= $rm->umur; ?></td>
                                            <td><?= $rm->Jk; ?></td>
                                            <td><?= $rm->posisi; ?></td>
                                            <td><?= $rm->plant; ?></td>
                                            <td><?= $rm->tglRegis; ?></td>
                                            <td><a href="<?= base_url('home/laporanByTrx/' . $rm->trxId . '/frm-dtkry'); ?>" class="btn btn-sm btn-info fw-bold"><i class="fas fa-notes-medical text-center"></i> Data Pasien</a></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-auto col-lg-5 mx-1 pe-2 my-3">
        <div class="card border border-success">
            <div class="card-header bg-secondary border border-success">
                <div class="row">
                    <div class="col-9">
                        <h5 class="card-title">DATA HASIL LAB</h5>
                    </div>
                    <div class="col-3 text-end">
                        <button type="button" class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalInputHasilLab">
                            <i class='fas fa-plus-circle'></i> Data
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table custom-table table-hover">
                    <?php if (empty($hasilLab)) : ?>
                        <thead>
                            <tr class="text-center">
                                <th scope="col" class="no-sort text-center align-middle bg-light">Keterangan</th>
                                <th scope="col" class="col-2 no-sort text-center align-middle bg-light">File</th>
                                <th scope="col" class="no-sort text-center align-middle bg-light">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center">
                                <td colspan="3">
                                    <h5><i>TIDAK ADA DATA HASIL LABORATORIUM</i></h5>
                                </td>
                            </tr>
                        </tbody>
                </table>
            <?php else : ?>
                <table class="table custom-table table-hover" id="tbl_hasilLab">
                    <thead>
                        <tr>
                            <th scope="col" class="no-sort text-start bg-light">Keterangan</th>
                            <th scope="col" class="col-2 no-sort text-center align-middle bg-light">File</th>
                            <th scope="col" class="no-sort text-center align-middle bg-light">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasilLab as $hL) : ?>
                            <tr class="text-center">
                                <td class="text-start"><?= $hL->keteranganLab; ?></td>
                                <td><?= $hL->fileLab; ?></td>
                                <td>
                                    <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/deleteHasilLab/' . $idShare . '/' . $hL->fileLab) ?>');"><i class="fa fa-trash"></i> Hapus</a>
                                    <a class="btn btn-sm btn-primary fw-bold mb-1" href="<?= base_url('home/downloadHasilLab/' . $idShare . '/' . $hL->fileLab) ?>"><i class="fa fa-file-download"></i> Download</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Modal Input Hasil Lab START-->
    <div class="modal fade" id="modalInputHasilLab" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">INPUT HASIL PEMERIKSAAN LABORATORIUM</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('home/inputHasilLab/' . $idShare); ?>" method="post" enctype="multipart/form-data" id="formHasilLab">
                    <div class="modal-body">
                        <div class="col mb-3">
                            <label for="ketHasilLab" class="form-label control-label">Keterangan Hasil Laboratorium</label>
                            <input type="text" name="ketHasilLab" id="ketHasilLab" class="form-control" placeholder="Keterangan Pemeriksaan Laboratorium" autocomplete="off">
                            <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                            <input type="hidden" name="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                        </div>
                        <div class="col mb-3">
                            <label for="fileLab" class="form-label control-label">File</label>
                            <input type="file" class="form-control" name="fileLab" id="fileLab" accept=".pdf">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Input Hasil Lab END-->
</div>
<script>
    // Start DataTables Rekam Medis
    $(document).ready(function() {
        $("#tbl_RekamMedis").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
    // End DataTables Rekam Medis

    // Start DataTables Hasil Lab
    $(document).ready(function() {
        $("#tbl_hasilLab").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
    // End DataTables Hasil Lab
</script>

</body>


</html>