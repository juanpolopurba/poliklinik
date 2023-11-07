<?php
unset($_SESSION['trxId']);
?>
<div class="container-lg mt-1">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-4">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA KUNJUNGAN</h1>
                    </div>
                    <div class="card-footer text-center bg-white">
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                            <?php foreach ($queryPasienTrx as $stat) : ?>
                                <?php if ($stat->status !== 'Selesai Pengobatan') : ?>
                                    <a onclick="backToDashboard('<?= base_url('home/dashboardUser') ?>')" class="btn btn-danger text-center fw-bold me-auto')"><i class="fa fa-arrow-alt-circle-left"></i> Kembali</a>
                                    <a onclick="selesaiResult('<?= base_url('home/tombolSelesai/' . $stat->trxId) ?>')" class="btn btn-warning text-center fw-bold me-1">Selesaikan Pengobatan</a>
                                <?php else : ?>
                                    <a href="<?= base_url('home/dashboardUser') ?>" class="btn btn-danger text-center fw-bold me-1"><i class="fa fa-arrow-alt-circle-left"></i> Kembali</a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <a href="<?= base_url('/home/dataPasien') ?>" class="btn btn-danger text-center fw-bold me-1"><i class="fa fa-arrow-alt-circle-left"></i> Kembali</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>
    <div class="d-flex flex-row">
        <?php foreach ($queryPasienTrx as $pasien) : ?>
            <div class="col-lg-8 me-2 d-flex flex-col">
                <div class="card flex-fill mb-2">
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
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->id_share; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">NAMA PASIEN</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->nama; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">USIA</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->umur; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">JENIS KELAMIN</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->Jk; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">DEPARTEMEN</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->posisi; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">PLANT</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->plant; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">TANGGAL BEROBAT</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->tglRegis; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">TENSI DARAH</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->tensi_drh; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">SUHU BADAN</span>
                                        <input type="text" class="form-control text-end" placeholder="Suhu Badan" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->suhuBdn; ?>" readonly>
                                        <span class="input-group-text" id="addon-wrapping">°C</span>

                                    </div>
                                </div>
                                <div class="col me-1 pe-0 py-3">
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">GULA DARAH</span>
                                        <input type="text" class="form-control text-end" placeholder="Gula Darah" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->gulaDrh; ?>" readonly>
                                        <span class="input-group-text" id="addon-wrapping">mg/dL</span>

                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">JENIS KONSULTASI</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->consultationType; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">JENIS INSIDEN</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->incidentType; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">KLASIFIKASI TERAPI</span>
                                        <input type="text" class="form-control text-end" placeholder="Klasifikasi Terapi" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->therapyClassification; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">STATUS KEBUGARAN</span>
                                        <input type="text" class="form-control text-end" placeholder="Status Kebugaran" aria-label="Username" aria-describedby="addon-wrapping" value="<?= $pasien->fitnessType; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">PETUGAS</span>
                                        <input type="text" class="form-control text-end" aria-describedby="addon-wrapping" value="<?= $pasien->medicOfficer; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text" id="addon-wrapping">DOKTER</span>
                                        <input type="text" class="form-control text-end" placeholder="Akan Tampil Saat Selesai Pemeriksaan" aria-label="Username" aria-describedby="addon-wrapping" value="Dr. <?= $pasien->dokNama ?? '-'; ?>" readonly>
                                    </div>
                                    <div class="input-group flex-nowrap mb-2">
                                        <span class="input-group-text me-5" id="addon-wrapping">KETERANGAN SURAT</span>
                                        <div class="d-flex justify-content-end align-items-center">
                                            <?php if ($pasien->suratSakit == 'Y') : ?>
                                                <button type="button" class="btn btn-sm btn-info fw-bold me-1" id="btnSuratSakit">Surat Sakit</button>
                                            <?php elseif ($pasien->suratRujuk == 'Y') : ?>
                                                <button type="button" class="btn btn-sm btn-info fw-bold" id="btnSuratRujuk">Surat Rujuk</button>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-sm btn-warning fw-bold" id="btnSuratRujuk" disabled>Tidak Ada Surat Sakit / Rujuk</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; //endforeach queryPasienTrx 
        ?>
        <div class="col-lg-4" style="height: 50%;">
            <div class="card mb-2">
                <div class="card-header">Resep Obat</div>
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
                            if (empty($resepByTrx)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center fw-bold">Resep Obat Masih Kosong</td>
                                </tr>
                                <?php else :
                                foreach ($resepByTrx as $resep) :
                                    $namaObat = explode(', ', $resep->KeteranganObt);
                                    $jumlahObat = explode(', ', $resep->quantity);
                                    $satuanObat = explode(', ', $resep->aturan);

                                    for ($i = 0; $i < count($namaObat); $i++) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $namaObat[$i]; ?></td>
                                            <td class="text-center"><?= $jumlahObat[$i]; ?></td>
                                            <td><?= $satuanObat[$i]; ?> /Hari</td>
                                        </tr>
                            <?php endfor;
                                endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-header">Keluhan Dan Diagnosa</div>
                <div class="card-body py-1">
                    <div class="col-lg-12 py-1">
                        <div class="form-group mb-2">
                            <label for="keluhan" class="form-label control-label">Keluhan</label>
                            <input type="text" class="form-control" name="keluhan" rows="2" value="<?= $pasien->keluhan; ?>" readonly></input>
                        </div>
                        <?php if (empty($queryDiagnosaTrx)) : ?>
                            <div class="form-group mb-2 mx-1">
                                <label class="form-label control-label">Diagnosa</label>
                                <span class="input-group-text">
                                    Belum Ada Data Diagnosa
                                </span>
                            </div>
                        <?php else : ?>
                            <?php foreach ($queryDiagnosaTrx as $diag) : ?>
                                <div class="form-group mb-2 mx-1">
                                    <label for="diagnosa" class="form-label control-label">Diagnosa</label>
                                    <textarea type="text" class="form-control" name="diagnosa" rows="2" readonly><?= $diag->KetDiagnosa; ?></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="anjuran" class="form-label control-label">Anjuran</label>
                                    <input type="text" class="form-control" name="anjuran" value="<?= $diag->terapi; ?>" readonly></input>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
<script>
    function selesaiResult(url) {
        Swal.fire({
            title: "Yakin Ingin Menyelesaikan Pengobatan ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#4CAF50",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Selesaikan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
</body>

</html>