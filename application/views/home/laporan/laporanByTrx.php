<div class="px-3 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3">
            <div class="col">
                <div class="button mt-2">
                    <?php if ($login['roleId'] !== 'DOKTER') :
                        $idShare = explode('-', $this->uri->segment(3));
                    ?>
                        <?php if ($this->uri->segment(4) == 'frm-dtkry') : ?>
                            <a href="<?= base_url('/home/detailDataKaryawan/' . $idShare[2]) ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                    <i class="fas fa-chevron-left"></i> Halaman Data Karyawan</button>
                            </a>
                        <?php else : ?>
                            <a href="<?= base_url('/home/dataLaporan') ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                    <i class="fas fa-chevron-left"></i> Halaman Laporan</button>
                            </a>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php if (isset($backToInputPasien)) : ?>
                            <a href="<?= base_url('/home/inputDiagnosa/' . $backToInputPasien) ?>"><button type="button" class="btn btn-danger tombolTambahData text-center fw-bold">
                                    <i class="fas fa-chevron-left"></i> Halaman Input Diagnosa</button>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-sm-4 text-center d-flex align-items-center justify-content-center">
                <h2>DATA LAPORAN PASIEN</h2>
            </div>
            <div class="col-sm-4">
                <div class="button mt-2 text-end">
                    <a href="<?= base_url('/home/rekamMedis/') . $id_share ?>"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                            Halaman Rekam Medis <i class="fas fa-chevron-right"></i></button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="content">
        <div class="row justify-content-center">
            <?php foreach ($pasienByTrx as $pasien) :
                $tensi = $pasien->tensi_drh;
                $nama = $pasien->nama;
                $tglBerobat = $pasien->tglRegis;
            ?>
                <div class="col-sm-auto col-lg-7 mx-1 px-0 pb-0 mb-1">
                    <div class="card border border-success">
                        <div class="card-header bg-secondary fw-bold text-center border border-success text-white">
                            DETAIL LAPORAN PASIEN POLIKLINIK
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4" id="colFotoKaryawan">
                                    <img src="<?= base_url('foto-karyawan/') . $fotoKaryawan; ?>" style="width: 250px; height: 280px;" alt="Foto Pasien">
                                </div>
                                <div class="col-8">
                                    <div class="table-responsive">
                                        <table class="table custom-table table-hover">
                                            <tr>
                                                <td>ID SHARE</td>
                                                <td class="text-end"><?= $pasien->id_share; ?></td>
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
                        <div class="card-header text-center bg-secondary border border-success text-white">
                            <b>KETERANGAN PENGOBATAN</b>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
                                    <?php foreach ($diagnosaByTrx as $diag) : ?>
                                        <tr>
                                            <td>TANGGAL PENGOBATAN</td>
                                            <td class="text-end"><?= $pasien->tglRegis ?></td>
                                        </tr>
                                        <tr>
                                            <td>KETERANGAN PASIEN</td>
                                            <td class="text-end"><?= $pasien->ketBerobat ?></td>
                                        </tr>
                                        <tr>
                                            <td>KELUHAN</td>
                                            <td class="text-end ps-3"><?= $pasien->keluhan; ?></td>
                                        </tr>
                                        <tr>
                                            <td>CONSULTATION TYPE</td>
                                            <td class="text-end ps-3"><?= $pasien->consultationType; ?></td>
                                        </tr>
                                        <tr>
                                            <td>INCIDENT TYPE</td>
                                            <td class="text-end ps-3"><?= $pasien->incidentType; ?></td>
                                        </tr>
                                        <tr>
                                            <td>KETERANGAN SURAT</td>
                                            <?php if ($pasien->suratRujuk == 'Y' && $pasien->suratSakit == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#modalSuratRujuk">Surat Rujuk</button>
                                                    <button type="button" class="btn btn-sm btn-info fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#modalSuratSakit">Surat Sakit</button>
                                                </td>
                                            <?php elseif ($pasien->suratRujuk == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold">Surat Rujuk</button>
                                                </td>
                                            <?php elseif ($pasien->suratSakit == 'Y') : ?>
                                                <td class="text-end">
                                                    <button type="button" class="btn btn-sm btn-info fw-bold" data-bs-toggle="modal" data-bs-target="#modalSuratSakit">Surat Sakit</button>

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
                <div class="col-sm-auto col-lg-4 mx-1 px-0 mb-2">
                    <div class="card mb-1 border border-success">
                        <div class="card-header fw-bold bg-secondary text-center border-success text-white">
                            DATA DIAGNOSA
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table table-hover">
                                    <?php foreach ($diagnosaByTrx as $diag) : ?>
                                        <tr>
                                            <td colspan="2">SUBJECTIVE</td>
                                            <td class="text-end"><textarea name="subjective" id="subjective" cols="30" rows="1" class="form-control" disabled><?= $diag->subjective; ?></textarea></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">OBJECTIVE</td>
                                            <td class="text-end"><textarea name="objective" id="objective" cols="30" rows="1" class="form-control" disabled><?= $diag->objective; ?></textarea></td>

                                        </tr>
                                        <tr>
                                            <td colspan="2">DIAGNOSA</td>
                                            <td class="text-end"><textarea name="diagnosa" id="diagnosa" cols="30" rows="2" class="form-control" disabled><?= $diag->KetDiagnosa; ?></textarea></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">ANJURAN</td>
                                            <td class="text-end"><textarea name="anjuran" id="anjuran" cols="30" rows="2" class="form-control" disabled><?= $diag->terapi; ?></textarea></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">THERAPY CLASSIFICATION</td>
                                            <td class="text-end"><input type="text" name="therapy" id="therapy" class="form-control" value="<?= $pasien->therapyClassification; ?>" disabled></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">FITNESS STATUS</td>
                                            <td class="text-end"><input type="text" name="fitness" id="fitness" class="form-control" value="<?= $pasien->fitnessType; ?>" disabled></td>

                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3 border border-success">
                        <div class="card-header fw-bold border-success text-center bg-secondary text-white">
                            DATA RESEP OBAT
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
                                                    <td class="text-center"><?= $satuanObat[$i]; ?>/Hari</td>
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
    <!-- Modal Surat Sakit Start -->
    <div class="modal modal-lg" tabindex="-1" id="modalSuratSakit" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">SURAT KETERANGAN SAKIT</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" method="post" autocomplete="off" id="formSuratSakit">
                        <?php foreach ($suratSakit as $surat) : ?>
                            <!-- Form Surat Sakit Start -->
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="idShare" class="form-label control-label">ID SHARE</label>
                                        <input type="text" name="idShare" class="form-control" id="idShare" value="<?= $surat->idShare; ?>" readonly>
                                        <input type="hidden" name="trxId" value="<?= $surat->trxId; ?>">
                                        <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label control-label">Nama Pasien</label>
                                        <input type="text" name="nama" class="form-control" id="nama" value="<?= $surat->nama; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="umur" class="form-label control-label">Usia</label>
                                        <input type="text" name="umur" class="form-control" id="umur" value="<?= $pasien->umur; ?>" readonly>
                                    </div>
                                    <label for="tglAwal" class="form-label control-label">Tanggal Izin</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">Dari</span>
                                        <input type="text" class="form-control" id="tglAwal" name="tglAwal" placeholder="Tanggal Awal" value="<?= $surat->tglAwal; ?>" disabled>
                                        <span class="input-group-text">Sampai</span>
                                        <input type="text" class="form-control" id="tglAkhir" name="tglAkhir" placeholder="Tanggal Akhir" value="<?= $surat->tglAkhir; ?>" disabled>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="jk" class="form-label control-label">Jenis Kelamin</label>
                                        <input type="text" name="jk" class="form-control" id="jk" value="<?= $pasien->Jk; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="posisi" class="form-label control-label">Department</label>
                                        <input type="text" name="posisi" class="form-control" id="posisi" value="<?= $pasien->posisi; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="dokNama" class="form-label control-label">Nama Dokter</label>
                                        <input type="text" name="dokNama" class="form-control" id="dokNama" value="Dr. <?= $pasien->dokNama; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jmlHari" class="form-label control-label">Jumlah Hari</label>
                                        <input type="text" name="jmlHari" class="form-control" id="jmlHari" value="<?= $surat->jumlahHari; ?> Hari" readonly>
                                    </div>
                                </div>
                            </div>
                            <!-- Form Surat Sakit End -->
                        <?php endforeach; ?>
                </div>
                <div class=" modal-footer">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <a href="<?= base_url('Pdfgenerator/generateSuratSakit/' . $surat->trxId) ?>" class="btn btn-primary fw-bold" target="_blank">Cetak <i class="fas fa-print"></i></a>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Surat Sakit End -->

    <!-- Modal Surat Rujuk Start -->
    <div class="modal modal-lg" tabindex="-1" id="modalSuratRujuk" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">SURAT RUJUK</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" method="post" autocomplete="off" id="formSuratSakit">
                        <?php foreach ($suratRujuk as $surat) : ?>
                            <!-- Form Surat Sakit Start -->
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="idShare" class="form-label control-label">ID SHARE</label>
                                        <input type="text" name="idShare" class="form-control" id="idShare" value="<?= $surat->idShare; ?>" readonly>
                                        <input type="hidden" name="trxId" value="<?= $surat->trxId; ?>">
                                        <input type="hidden" name="created_by" value="<?= $login['nama']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label control-label">Nama</label>
                                        <input type="text" name="nama" class="form-control" id="nama" value="<?= $surat->nama; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tglLahir" class="form-label control-label">Tanggal Lahir</label>
                                        <input type="text" name="tglLahir" class="form-control" id="tglLahir" value="<?= $surat->tglLahir; ?>" readonly>
                                        <div class="mb-3">
                                            <label for="jk" class="form-label control-label">Jenis Kelamin</label>
                                            <input type="text" name="jk" class="form-control" id="jk" value="<?= $pasien->Jk; ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="diagnosis" class="form-label control-label">Diagnosis</label>
                                        <input type="text" name="diagnosis" class="form-control" id="diagnosis" value="<?= $surat->diagnosis; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pemeriksaan" class="form-label control-label">Permintaan Pemeriksaan</label>
                                        <input type="text" name="pemeriksaan" class="form-control" id="pemeriksaan" value="<?= $surat->pemeriksaan; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="dokNama" class="form-label control-label">Nama Dokter</label>
                                        <input type="text" name="dokNama" class="form-control" id="dokNama" value="Dr. <?= $pasien->dokNama; ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <!-- Form Surat Sakit End -->
                        <?php endforeach; ?>
                </div>
                <div class=" modal-footer">
                    <button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <a href="<?= base_url('Pdfgenerator/generateSuratRujuk/' . $surat->trxId) ?>" class="btn btn-primary fw-bold" target="_blank">Cetak <i class="fas fa-print"></i></a>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Surat Rujuk End -->

</div>
<script>
    var textarea = document.getElementById('anjuran');

    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
</script>
</body>


</html>