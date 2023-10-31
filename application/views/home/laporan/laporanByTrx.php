<div class="px-4 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col-sm-4">
                <div class="button mt-2">
                    <a href="<?= base_url('/home/viewLaporan') ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                            <i class="fas fa-chevron-left"></i> Kembali</button>
                    </a>
                </div>
            </div>
            <div class="col-sm-4 text-center d-flex align-items-center justify-content-center">
                <h2>DATA LAPORAN PASIEN</h2>
            </div>
            <div class="col-sm-4">
                <div class="button mt-2 text-end">
                    <a href="<?= base_url('/home/rekamMedis/') . $id_share ?>"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                            Rekam Medis <i class="fas fa-chevron-right"></i></button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="content">
        <div class="row">
            <?php foreach ($pasienByTrx as $pasien) : ?>
                <div class="col mx-1 px-0 mb-2">
                    <div class="card">
                        <div class="card-header">
                            DATA PASIEN POLIKLINIK - <?= $pasien->nama; ?>
                        </div>
                        <div class="card-body">
                            <div class="row row-col-2">
                                <div class="col-4" id="colFotoKaryawan">
                                    <img src="<?= base_url('foto-karyawan/') . $fotoKaryawan; ?>" style="width: 100%; height: 100%;" alt="Foto Pasien">
                                </div>
                                <div class="col-8">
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
                    </div>
                </div>
                <div class="col-3 mx-1 px-0 mb-2">
                    <div class="card mb-3">
                        <div class="card-header">
                            DATA DIAGNOSA - <?= $this->uri->segment(3); ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
                                    <?php foreach ($diagnosaByTrx as $diag) : ?>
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
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-3 mx-1 px-0 mb-3">
                    <div class="card mb-3">
                        <div class="card-header">
                            DATA RESEP OBAT - <?= $this->uri->segment(3); ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center">NAMA</th>
                                            <th class="text-center">JUMLAH</th>
                                            <th class="text-center">ANJURAN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($resepByTrx as $resep) : ?>
                                            <?php
                                            $iterasi = count($namaObat);
                                            for ($i = 0; $i < $iterasi; $i++) : ?>
                                                <tr>
                                                    <td class="text-center"><?= $namaObat[$i]; ?></td>
                                                    <td class="text-center"><?= $jumlahObat[$i]; ?></td>
                                                    <td class="text-center"><?= $satuanObat[$i]; ?></td>
                                                </tr>
                                            <?php endfor; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>


</html>