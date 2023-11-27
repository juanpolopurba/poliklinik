<div class="container-lg mt-1">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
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
                            <a href="<?= base_url('/home/dashboardDokter') ?>" class="btn btn-danger text-center fw-bold me-1"><i class="fa fa-arrow-alt-circle-left"></i> Kembali</a>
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
                <div class="card flex-fill mb-2 border border-success">
                    <div class="card-header bg-secondary border border-success text-white">
                        <div class="row">
                            <div class="col">
                                <h5>Data Pasien</h5>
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
                                    <div class="input-group flex-nowrap">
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
                                        <span class="input-group-text me-5" id="btnSuratSakit">SURAT</span>
                                        <div class="ms-5 d-flex justify-content-end align-items-center text-end">
                                            <?php if ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                                <?php if ($pasien->suratSakit == 'Y') : ?>
                                                    <button type="button" class="btn btn-sm btn-info fw-bold me-1 ms-5" id="btnSuratSakit" data-bs-toggle="modal" data-bs-target="#suratSakitModal">Surat Sakit</button>
                                                <?php endif; ?>
                                                <?php if ($pasien->suratRujuk == 'Y') : ?>
                                                    <button type="button" class="btn btn-sm btn-info fw-bold me-1" id="btnSuratRujuk" data-bs-toggle="modal" data-bs-target="#suratRujukModal">Surat Rujuk</button>
                                                <?php endif; ?>
                                                <?php if ($pasien->suratRujuk == 'N' && $pasien->suratSakit == 'N') : ?>
                                                    <button type="button" class="btn btn-sm btn-warning fw-bold" id="btnSuratRujuk" disabled>Tidak Ada Surat Sakit / Rujuk</button>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-sm btn-warning fw-bold" disabled>Belum Selesai Pemeriksaan!</button>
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
            <div class="card mb-2 border border-success">
                <div class="card-header bg-secondary border border-success text-white">Keluhan Dan Diagnosa</div>
                <div class="card-body py-1">
                    <div class="col-lg-12 py-1">
                        <div class="form-group mb-2">
                            <label for="keluhan" class="form-label control-label">Keluhan</label>
                            <input type="text" class="form-control" name="keluhan" rows="2" id="keluhan" value="<?= $pasien->keluhan; ?>" readonly></input>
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
                                    <textarea type="text" class="form-control" name="diagnosa" rows="2" id="diagnosa" readonly><?= $diag->KetDiagnosa; ?></textarea>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="anjuran" class="form-label control-label">Anjuran</label>
                                    <input type="text" class="form-control" name="anjuran" id="anjuran" value="<?= $diag->terapi; ?>" readonly></input>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card mb-2 border border-success">
                <div class="card-header bg-secondary border border-success text-white">Resep Obat</div>
                <div class="card-body">
                    <table class="table table-striped" id="tabelResep">
                        <thead>
                            <tr>
                                <td>NO</td>
                                <td>NAMA OBAT</td>
                                <td>JUMLAH</td>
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
                                            <td class="px-0"><?= $namaObat[$i]; ?></td>
                                            <td class="text-center"><?= $jumlahObat[$i]; ?></td>
                                            <td class="text-center"><?= $satuanObat[$i]; ?> /Hari</td>
                                        </tr>
                            <?php endfor;
                                endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Surat Sakit -->
    <div class="modal fade modal-lg" id="suratSakitModal" tabindex="-1" aria-labelledby="suratSakitModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?php foreach ($suratSakit as $ss) :
                ?>
                    <form action="<?= base_url('home/updateSuratSakit/') . $ss->trxId; ?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="suratSakitModalLabel">Surat Sakit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="idShare">ID SHARE</span>
                                <input type="text" class="form-control text-end" name="idShare" aria-describedby="idShare" value="<?= $ss->idShare; ?>" readonly>
                                <input type="hidden" name="updated_by" value="<?= $login['nama']; ?>">
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="namaSuratSakit">NAMA</span>
                                <input type="text" class="form-control text-end" name="namaSuratSakit" aria-describedby="namaSuratSakit" value="<?= $ss->nama; ?>" readonly>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="umurSuratSakit">USIA</span>
                                <input type="text" class="form-control text-end" name="umurSuratSakit" aria-describedby="umurSuratSakit" value="<?= $ss->umur; ?>" readonly>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="jkSuratSakit">JENIS KELAMIN</span>
                                <input type="text" class="form-control text-end" name="jkSuratSakit" aria-describedby="jkSuratSakit" value="<?= $ss->jk; ?>" readonly>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="posisiSuratSakit">DEPARTMENT</span>
                                <input type="text" class="form-control text-end" name="posisiSuratSakit" aria-describedby="posisiSuratSakit" value="<?= $ss->posisi; ?>" readonly>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="tglAwalSakit">DARI TANGGAL</span>
                                <input type="text" class="form-control text-end" name="tglAwal" id="tglAwalSakitInput" aria-describedby="tglAwalSakit" value="<?= $ss->tglAwal; ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?>>
                                <span class="input-group-text" id="tglAkhirSakit">SAMPAI</span>
                                <input type="text" class="form-control text-end" name="tglAkhir" id="tglAkhirSakitInput" aria-describedby="tglAkhirSakit" value="<?= $ss->tglAkhir; ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?>>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="namaDokterSuratSakit">NAMA DOKTER</span>
                                <input type="text" class="form-control text-end" aria-describedby="namaDokterSuratSakit" name="namaDokterSuratSakit" list="dataDokter" value="<?= 'Dr. ' . $ss->created_by; ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?>>
                                <datalist id="dataDokter">
                                    <?php foreach ($dokterNama as $dokNama) { ?>
                                        <option value="<?= $dokNama->nama; ?>" data-id="<?= $dokNama->id; ?>"><?= $dokNama->ijinPraktek; ?></option>
                                    <?php } //query All Data Diagnosa
                                    ?>
                                </datalist>
                            </div>
                            <div class="input-group flex-nowrap mb-2">
                                <span class="input-group-text" id="tglFormSuratSakit">TANGGAL PEMBUATAN SURAT</span>
                                <input type="text" class="form-control text-end" name="tglFormSuratSakit" aria-describedby="tglFormSuratSakit" value="<?= $ss->created_at; ?>" readonly>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                            <?php if ($login['roleId'] !== 'DOKTER') : ?>
                                <a href="<?= base_url('Pdfgenerator/generateSuratSakit/' . $ss->trxId) ?>" target="_blank" class="btn btn-primary">Cetak <i class="fas fa-print"></i></a>
                                <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                                    <button type="submit" class="btn btn-success">Simpan <i class="fas fa-save"></i></button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Modal Surat Sakit ENDS -->
    <!-- Modal Surat Rujuk -->
    <div class="modal fade modal-lg" id="suratRujukModal" tabindex="-1" aria-labelledby="suratRujukModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?php foreach ($suratRujuk as $sr) : ?>
                    <form action="<?= base_url('home/updateSuratRujuk/' . $sr->trxId) ?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="suratRujukModalLabel">Surat Rujuk</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col">
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="idShare">ID SHARE</span>
                                    <input type="text" class="form-control text-end" name="idShare" aria-describedby="idShare" value="<?= $sr->idShare; ?>">
                                    <input type="hidden" name="update_by" value="<?= $login['nama']; ?>">
                                    <input type="hidden" name="trxId" value="<?= $sr->trxId ?>">
                                </div>
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="namaSuratSakit">NAMA</span>
                                    <input type="text" class="form-control text-end" name="nama" aria-describedby="namaSuratSakit" value="<?= $sr->nama; ?>" readonly>
                                </div>
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="jkSuratSakit">JENIS KELAMIN</span>
                                    <input type="text" class="form-control text-end" aria-describedby="jkSuratSakit" name="jk" value="<?= $sr->jk; ?>" readonly>
                                </div>
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="tglLahir">TANGGAL LAHIR</span>
                                    <input type="text" class="form-control text-end" aria-describedby="tglLahir" name="tglLahir" value="<?= $sr->tglLahir; ?>" readonly>
                                </div>
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="namaDokterSuratRujuk">NAMA DOKTER</span>
                                    <input type="text" class="form-control text-end" list="dataDokter" aria-describedby="namaDokterSuratRujuk" name="namaDokterSuratRujuk" value="<?= $sr->created_by; ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?>>
                                </div>
                                <div class="input-group flex-nowrap mb-2">
                                    <span class="input-group-text" id="tglFormSuratSakit">TANGGAL PEMBUATAN SURAT</span>
                                    <input type="text" class="form-control text-end" aria-describedby="tglFormSuratSakit" value="<?= $sr->created_at; ?>" readonly>
                                </div>
                            </div>
                            <div class="col">
                                <label class="form-label" for="diagnosis" id="diagnosis">Diagnosa</label>
                                <div class="input-group flex-nowrap mb-2">
                                    <input type="text" class="form-control" name="diagnosis" id="diagnosis" aria-describedby="diagnosis" value="<?= $sr->diagnosis; ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?> placeholder="Masukan Nama / Kode Diagnosa">
                                </div>
                                <label class="form-label" for="pemeriksaan" id="pemeriksaan">Permintaan Pemeriksaan</label>
                                <div class="input-group flex-nowrap mb-2">
                                    <?php
                                    $pecah = explode(' + ', $sr->pemeriksaan);
                                    if (count($pecah) >= 2) {
                                        $pemeriksaan = implode(', ', $pecah);
                                    }
                                    ?>
                                    <input type="text" class="form-control" name="pemeriksaan" id="pemeriksaan" aria-describedby="pemeriksaan" value="<?= count($pecah) >= 2 ? $pemeriksaan : $sr->pemeriksaan ?>" <?= ($login['roleId'] !== 'SUPERUSER') ?  'readonly' : '' ?>>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                            <?php if ($login['roleId'] !== 'DOKTER') : ?>
                                <a href="<?= base_url('Pdfgenerator/generateSuratRujuk/' . $sr->trxId) ?>" target="_blank" class="btn btn-primary">Cetak <i class="fas fa-print"></i></a>
                                <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                                    <button type="submit" class="btn btn-success">Simpan <i class="fas fa-save"></i></button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Modal Surat Rujuk ENDS -->

</div>
<script>
    flatpickr("#tglAwalSakitInput", {
        minDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#tglAkhirSakitInput", {
        minDate: "today",
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });

    var input = document.querySelector('input[id=pemeriksaan')
    var tagify = new Tagify(input, {})

    var input = document.querySelector('input[id=diagnosis')
    var tagify = new Tagify(input, {
        whitelist: [
            <?php foreach ($diagnosa as $row) : ?>
                <?= '"' . $row->KetDiagnosa . '"' . ',' ?>
            <?php endforeach; ?>
        ],
        dropdown: {
            position: "input",
            enabled: 0
        }
    })
</script>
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