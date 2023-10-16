<div class="px-4 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
                <div class="button mt-2">
                    <a href="<?= base_url('/home/dataLaporan') ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                            <i class="fas fa-chevron-left"></i> Kembali</button>
                    </a>
                </div>
            </div>
            <div class="col">

            </div>
            <div class="col">
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="content">
        <div class="row">
            <?php foreach ($pasienByTrx as $pasien) : ?>
                <div class="col mb-2">
                    <div class="card">
                        <div class="card-header">
                            DATA PASIEN POLIKLINIK - <?= $pasien->nama; ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">

                                    <tr>
                                        <td>ID SHARE</td>
                                        <td class="text-end"><?= $pasien->trxId; ?></td>
                                    </tr>
                                    <tr>
                                        <td>NAMA</td>
                                        <td class="text-end"><?= $pasien->nama; ?></td>
                                    </tr>
                                    <tr>
                                        <td>USIA</td>
                                        <td class="text-end"><?= $pasien->umur; ?></td>
                                    </tr>
                                    <tr>
                                        <td>JENIS KELAMIN</td>
                                        <td class="text-end"><?= $pasien->Jk; ?></td>
                                    </tr>
                                    <tr>
                                        <td>DEPARTEMEN</td>
                                        <td class="text-end"><?= $pasien->posisi; ?></td>
                                    </tr>

                                    <tr>
                                        <td>PLANT</td>
                                        <td class="text-end"><?= $pasien->plant; ?></td>
                                    </tr>

                                </table>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-auto mb-2">
                    <div class="card mb-3">
                        <?php foreach ($diagnosaByTrx as $diag) : ?>
                            <div class="card-header">
                                DATA DIAGNOSA - <?= $diag->trxId; ?>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table custom-table table-hover">
                                        <tr>
                                            <td>TENSI</td>
                                            <td class="text-end"><?= $diag->trxId; ?></td>
                                        </tr>
                                        <tr>
                                            <td>KELUHAN</td>
                                            <td class="text-end ps-3"><?= $pasien->keluhan; ?></td>
                                        </tr>
                                        <tr>
                                            <td>DIAGNOSA</td>
                                            <td class="text-end ps-3"><?= $diag->KetDiagnosa; ?></td>
                                        </tr>
                                        <tr>
                                            <td>ANJURAN</td>
                                            <td class="text-end ps-3"><?= $diag->terapi; ?></td>
                                        </tr>
                                        <tr>
                                            <td>KETERANGAN SURAT</td>
                                            <?php if ($pasien->suratRujuk == 'Y' && $pasien->suratSakit == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold">Surat Rujuk</button>
                                                    <button type="button" class="btn btn-sm btn-info fw-bold">Surat Sakit</button>
                                                </td>
                                            <?php elseif ($pasien->suratRujuk == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold">Surat Rujuk</button>
                                                </td>
                                            <?php elseif ($pasien->suratSakit == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold">Surat Sakit</button>
                                                </td>
                                            <?php else : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-warning fw-bold">Tidak Ada Surat</button>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-auto mb-3">
                    <div class="card mb-3">
                        <?php foreach ($resepByTrx as $resep) : ?>
                            <div class="card-header">
                                DATA RESEP OBAT - <?= $resep->trxId; ?>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table custom-table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">NAMA</th>
                                                <th class="text-center">SATUAN</th>
                                                <th class="text-center">JUMLAH</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $iterasi = count($namaObat);
                                            for ($i = 0; $i < $iterasi; $i++) : ?>
                                                <tr>
                                                    <td class="text-center"><?= $namaObat[$i]; ?></td>
                                                    <td class="text-center"><?= $satuanObat[$i]; ?></td>
                                                    <td class="text-center"><?= $jumlahObat[$i]; ?></td>
                                                </tr>
                                            <?php endfor; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="row my-4">
            <div class="col">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h3 class="text-center">REKAM MEDIS PASIEN</h3>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                    </div>
                </div>
                <div class="card">
                    <?php foreach ($resepByTrx as $resep) : ?>
                        <div class="card-header">
                            REKAM MEDIS - <?= $resep->trxId; ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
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
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>


</html>