<?php
unset($_SESSION['trxId']);
?>
<div class="container-sm mt-5">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-4">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA KUNJUNGAN</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url('/home') ?>" class="btn btn-danger text-center fw-bold me-1"><i class="fa fa-arrow-alt-circle-left"></i> Kembali</a>
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>
    <div class="row">
        <?php foreach ($queryPasienTrx as $pasien) : ?>
            <div class="col-lg-8">
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                Data Pasien
                            </div>
                            <div class="col text-end">
                                <?php if ($pasien->status == 'Proses') : ?>
                                    <button type="button" class="btn btn-sm btn-warning fw-bold">PROSES</button>
                                <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                    <button type="button" class="btn btn-sm btn-info fw-bold">SELESAI PEMERIKSAAN</button>
                                <?php else : ?>
                                    <button type="button" class="btn btn-sm btn-success fw-bold">SELESAI KUNJUNGAN</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col me-1 pe-0 py-3">
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">ID SHARE</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->id_share; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">NAMA PASIEN</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->nama; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">USIA</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->umur; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">JENIS KELAMIN</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->Jk; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">DEPARTEMEN</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->posisi; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">PLANT</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->plant; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col me-1 px-0 py-3">
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">TANGGAL BEROBAT</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->tglRegis; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">TENSI DARAH</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->tensi_drh; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">SUHU BADAN</span>
                                        <input type="text" class="form-control text-end" placeholder="Suhu Badan" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->suhuBdn; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">GULA DARAH</span>
                                        <input type="text" class="form-control text-end" placeholder="Gula Darah" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->gulaDrh; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">PETUGAS</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->created_by; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">DOKTER</span>
                                        <input type="text" class="form-control text-end" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->dokNama ?? '-'; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-12 py-3 d-flex">
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text">KELUHAN</span>
                                        <textarea class="form-control" aria-label="With textarea" rows="2" readonly><?= $pasien->keluhan; ?></textarea>
                                    </div>
                                    <?php foreach ($queryDiagnosaTrx as $diag) : ?>
                                        <div class="input-group flex-nowrap mb-2 mx-1">
                                            <span class="input-group-text">DIAGNOSA</span>
                                            <textarea class="form-control" aria-label="With textarea" rows="2" readonly><?= $diag->KetDiagnosa; ?></textarea>
                                        </div>
                                        <div class="input-group flex-nowrap mb-2">
                                            <span class="input-group-text">ANJURAN</span>
                                            <textarea class="form-control" aria-label="With textarea" rows="2" readonly><?= $diag->terapi; ?></textarea>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; //endforeach queryPasienTrx 
        ?>
        <div class="col">
            <div class="card mb-2">
                <div class="card-header">Data Obat</div>
                <div class="card-body">
                    <table class="table table-striped" id="tabelResep">
                        <thead>
                            <tr>
                                <td>NO</td>
                                <td>NAMA OBAT</td>
                                <td>JUMLAH OBAT</td>
                                <td>ANJURAN</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($resepByTrx as $resep) :
                                $namaObat = explode(', ', $resep->KeteranganObt);
                                $jumlahObat = explode(', ', $resep->quantity);
                                $satuanObat = explode(', ', $resep->satuan);

                                for ($i = 0; $i < count($namaObat); $i++) : ?>

                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $namaObat[$i]; ?></td>
                                        <td class="text-center"><?= $jumlahObat[$i]; ?></td>
                                        <td><?= $satuanObat[$i]; ?></td>
                                    </tr>

                                <?php endfor; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


</div>
</body>

</html>