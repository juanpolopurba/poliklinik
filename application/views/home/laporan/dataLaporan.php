<div class="px-4 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-5">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA LAPORAN</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url('/home') ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                <i class="fas fa-house-user"></i> Dashboard
                            </button></a>
                        <a href="<?= base_url('/home/dataLaporan') ?>" class="me-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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
    <div class="content">
        <div class="card">
            <div class="card-header">
                DATA PASIEN POLIKLINIK
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table custom-table table-hover border-dark">
                        <thead>
                            <tr class="text-center">
                                <th scope="col" class="col-2">ID Berobat</th>
                                <th scope="col">ID Share</th>
                                <th scope="col" class="col-2">Nama</th>
                                <th scope="col">Usia</th>
                                <th scope="col">Jenis Kelamin</th>
                                <th scope="col">Departemen</th>
                                <th scope="col">Plant</th>
                                <th scope="col">Tanggal Berobat</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($uniqueDataLaporan as $pasien) : ?>
                                <tr class="text-center">
                                    <td><?= $pasien->trxId; ?></td>
                                    <td><?= $pasien->id_share; ?></td>
                                    <td><?= $pasien->nama; ?></td>
                                    <td><?= $pasien->umur; ?></td>
                                    <td><?= $pasien->Jk; ?></td>
                                    <td><?= $pasien->posisi; ?></td>
                                    <td><?= $pasien->plant; ?></td>
                                    <td><?= $pasien->tglRegis; ?></td>
                                    <td><a href="<?= base_url('home/laporanByTrx/' . $pasien->trxId); ?>" class="btn btn-sm btn-info fw-bold"><i class="fas fa-notes-medical text-center"></i> Data Pasien</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

    </body>


    </html>