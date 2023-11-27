<div class="px-4 container-fluid">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="content">
        <div class="row my-4">
            <div class="col">
                <div class="card title-data border-0">
                    <div class="card-header bg-white d-inline ">
                        <div class="row">
                            <div class="col">
                                <?php if ($login['roleId'] == 'DOKTER') :
                                    if (empty($backToInputPasien)) : ?>
                                        <a href="<?= base_url('/home/dashboardDokter') ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                                <i class="fas fa-chevron-left"></i> Kembali</button>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?= base_url('/home/inputDiagnosa/' . $backToInputPasien) ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                                <i class="fas fa-chevron-left"></i> Kembali</button>
                                        </a>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <a href="<?= base_url('/home/dataLaporan') ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                            <i class="fas fa-chevron-left"></i> Halaman Laporan</button>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="col">
                                <h3 class="text-center">REKAM MEDIS PASIEN</h3>
                            </div>
                            <div class="col">
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        REKAM MEDIS
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table custom-table table-hover" id="tbl_Rm">
                                <thead>
                                    <tr class="text-center">
                                        <th scope="col" class="col-2 no-sort text-center align-middle bg-light">ID Berobat</th>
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
                                                <td><?= $rm->trxId; ?></td>
                                                <td><?= $rm->id_share; ?></td>
                                                <td><?= $rm->nama; ?></td>
                                                <td><?= $rm->umur; ?></td>
                                                <td><?= $rm->Jk; ?></td>
                                                <td><?= $rm->posisi; ?></td>
                                                <td><?= $rm->plant; ?></td>
                                                <td><?= $rm->tglRegis; ?></td>
                                                <td><a href="<?= base_url('home/laporanByTrx/' . $rm->trxId); ?>" class="btn btn-sm btn-info fw-bold"><i class="fas fa-notes-medical text-center"></i> Data Pasien</a></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Start DataTables Rekam Medis
    $(document).ready(function() {
        $("#tbl_Rm").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
    // End DataTables Rekam Medis
</script>

</body>


</html>