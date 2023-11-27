<div class="px-1 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-5">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA LAPORAN BEROBAT LUAR</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url('home') ?><?= ($login['roleId'] == 'DOKTER') ? '/dashboardDokter' : '/dashboardUser'; ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                <i class="fas fa-house-user"></i> Dashboard
                            </button></a>
                        <a href="<?= base_url('/home/laporanBerobatLuar') ?>" class="me-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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
        <div class="card mb-5">
            <div class="card-header row d-flex-inline align-items-center">
                <div class="row row-col-3">
                    <div class="col title-card d-flex align-items-center">
                        <h2>DATA PENGOBATAN</h2>
                    </div>
                    <div class="col me-1">
                    </div>
                    <?php if ($login['roleId'] !== 'DOKTER') : ?>
                        <div class="col-auto text-center">
                            <form action="<?= base_url('home/exportBerobatLuar'); ?>" method="post" id="formExportRange">
                                <div class="row d-flex-inline align-items-center">
                                    <div class="col form-group my-1">
                                        <input type="date" id="tanggal_start" name="tanggal_start" class="form-control" placeholder="Tanggal Awal">
                                        <span id="tanggal_start_error" class="text-danger"></span>
                                    </div>
                                    <div class="col form-group my-1">
                                        <input type="date" id="tanggal_end" name="tanggal_end" class="form-control" placeholder="Tanggal Akhir">
                                        <span id="tanggal_end_error" class="text-danger"></span>
                                    </div>
                                    <div class="col form-group text-center d-flex justify-content-center align-items-center">
                                        <button type="submit" id="btnExport" class="btn btn-primary">Export To Excel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table custom-table table-hover border-dark" id="tbl_berobat_luar">
                        <thead>
                            <tr class="text-center">
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">NO</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">ID Share</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Nama</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Department</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Tanggal Terima Form</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Nama Tempat</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Nama Dokter</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Diagnosa</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Tanggal Pengobatan</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Jumlah Ijin</th>
                                <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                                    <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($berobatLuar as $pasien) :
                                $id = $pasien->trxId; ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= $pasien->idShare; ?></td>
                                    <td><?= $pasien->nama; ?></td>
                                    <td><?= $pasien->posisi; ?></td>
                                    <td class="text-center"><?= $pasien->tglTerimaForm; ?></td>
                                    <td><?= $pasien->namaTempat; ?></td>
                                    <td><?= $pasien->namaDokter; ?></td>
                                    <td><?= $pasien->diagnosa; ?></td>
                                    <td class="text-center"><?= $pasien->tglPengobatan; ?></td>
                                    <td class="text-center"><?= $pasien->jumlahHari; ?> Hari</td>
                                    <?php if ($login['roleId'] == 'SUPERUSER' || $login['roleId'] == 'ADMIN') : ?>
                                        <td class="col-w-2">
                                            <a href="<?= base_url('home/updateDataBerobatLuar/' . $pasien->trxId); ?>" class="btn btn-sm btn-warning fw-bold mb-1"><i class="far fa-edit"></i> Edit</a>
                                            <!-- <button type="button" class="btn btn-sm btn-warning fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#edit-<?= $pasien->trxId; ?>"><i class="far fa-edit"></i> Edit</button> -->
                                            <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/deleteBerobatLuar/') ?><?= $pasien->id ?>');"><i class="fa fa-trash"></i> Hapus</a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <!-- Modal Edit Data Berobat Luar START -->
                                <div class="modal fade modal-xl" id="edit-<?= $id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabel">DATA BEROBAT LUAR</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="<?= base_url('home/updateDataBerobatLuar/' . $pasien->trxId); ?>" method="post">
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="mb-2">
                                                                <label for="idShare" class="form-label">ID SHARE</label>
                                                                <input type="text" name="idShare" id="idShare" class="form-control" value="<?= $id; ?>" readonly>
                                                                <input type="hidden" name="update_by" value="<?= $login['nama'] ?>">
                                                                <input type="hidden" name="update_at" value="<?= date("Y-m-d H:i:s"); ?>">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="nama" class="form-label">NAMA</label>
                                                                <input type="text" name="nama" id="nama" class="form-control" value="<?= $pasien->nama; ?>" readonly>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="posisi" class="form-label">DEPARTMENT</label>
                                                                <input type="text" name="posisi" id="posisi" class="form-control" value="<?= $pasien->posisi; ?>" readonly>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="tglTerima" class="form-label">TANGGAL TERIMA FORM</label>
                                                                <input type="text" name="tglTerima" id="tglTerima" class="form-control" value="<?= $pasien->tglTerimaForm ?>" readonly>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="tglPengobatan" class="form-label">TANGGAL BEROBAT</label>
                                                                <input type="text" name="tglPengobatan" id="tglPengobatan" class="form-control" value="<?= $pasien->tglPengobatan; ?>">
                                                            </div>
                                                            <label for="tglAwal" class="form-label">TANGGAL SURAT SAKIT</label>
                                                            <div class="input-group mb-2">
                                                                <span class="input-group-text">TGL AWAL</span>
                                                                <input type="text" name="tglAwal" id="tglAwal" class="form-control" value="<?= $pasien->tglAwalSurDok; ?>">
                                                                <span class="input-group-text">TGL AKHIR</span>
                                                                <input type="text" name="tglAkhir" id="tglAkhir" class="form-control" value="<?= $pasien->tglAkhirSurDok; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="mb-2">
                                                                <label for="lokBerobat" class="form-label">TEMPAT BEROBAT</label>
                                                                <input type="text" name="lokBerobat" id="lokBerobat" class="form-control" value="<?= $pasien->namaTempat; ?>">
                                                            </div>
                                                            <div class="mb-2">
                                                                <?php
                                                                $pecah = explode(' + ', $pasien->diagnosa);
                                                                if (count($pecah) >= 2) {
                                                                    $diagnosis = implode(', ', $pecah);
                                                                }
                                                                ?>
                                                                <label for="dokNama" class="form-label">NAMA DOKTER</label>
                                                                <input type="text" name="dokNama" id="dokNama" class="form-control" value="<?= $pasien->namaDokter; ?>">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="diagnosa" class="form-label">DIAGNOSA</label>
                                                                <input type="text" name="diagnosa" id="diagnosa" class="form-control" value="<?= count($pecah) >= 2 ? $diagnosis : $pasien->diagnosa ?>" placeholder="Masukan Diagnosa">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="keterangan" class="form-label">Keterangan Berobat</label>
                                                                <input type="text" name="keterangan" id="keterangan" class="form-control" value="<?= $pasien->keterangan ?>">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label for="therapi" class="form-label">Obat Yang Diberikan</label>
                                                                <input type="text" name="therapi" id="therapi" class="form-control" value="<?= $pasien->obat ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger btn-md" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success btn-md">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Modal Edit Data Berobat Luar END -->
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <!-- Validasi Form Expot Excel Start -->
    <script>
        document.getElementById("formExportRange").addEventListener("submit", function(event) {
            const tanggalStart = document.getElementById("tanggal_start").value;
            const tanggalEnd = document.getElementById("tanggal_end").value;
            const tanggalStartError = document.getElementById("tanggal_start_error");
            const tanggalEndError = document.getElementById("tanggal_end_error");

            // Cek apakah kedua tanggal diisi
            if (tanggalStart === "" || tanggalEnd === "") {
                event.preventDefault(); // Hentikan pengiriman formulir

                // Tampilkan pesan kesalahan kustom
                if (tanggalStart === "") {
                    tanggalStartError.textContent = "Tanggal Awal harus diisi.";
                } else {
                    tanggalStartError.textContent = "";
                }

                if (tanggalEnd === "") {
                    tanggalEndError.textContent = "Tanggal Akhir harus diisi.";
                } else {
                    tanggalEndError.textContent = "";
                }
            } else {
                // Bersihkan pesan kesalahan jika kedua tanggal diisi
                tanggalStartError.textContent = "";
                tanggalEndError.textContent = "";
            }
        });
    </script>
    <!-- Validasi Form Expot Excel End -->

    <script>
        flatpickr("#tanggal_start", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tanggal_end", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tglAwal", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tglAkhir", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tglPengobatan", {
            dateFormat: "Y-m-d",
        });
    </script>
    <script>
        // Start DataTables Detail
        $(document).ready(function() {
            $("#tbl_berobat_luar").DataTable({
                order: [],
                columnDefs: [{
                    targets: "no-sort",
                    orderable: false,
                }, ],
            });
        });
        // End DataTables Detail
    </script>
    </body>

    </html>