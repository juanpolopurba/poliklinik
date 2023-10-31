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
        <div class="card mb-5" id="card_tblLaporan">
            <div class="card-header row d-flex-inline align-items-center">
                <div class="row row-col-3">
                    <div class="col title-card">
                        <h4>DATA PENGOBATAN</h4>
                    </div>
                    <div class="col me-1">

                    </div>
                    <div class="col text-end">
                        <!-- <form action="<?= base_url('home/generateExcel'); ?>" method="POST" id="formExportRange">
                            <div class="row d-flex-inline align-items-center">
                                <div class="col form-group my-1"> -->
                        <!-- <label for="tanggal_start" class="form-label">Tanggal Awal:</label> -->
                        <!-- <input type="date" id="tanggal_start" name="tanggal_start" class="form-control" placeholder="Tanggal Awal">
                                    <span id="tanggal_start_error" class="text-danger"></span>
                                </div>
                                <div class="col form-group my-1"> -->
                        <!-- <label for="tanggal_end" class="form-label">Tanggal Akhir:</label> -->
                        <!-- <input type="date" id="tanggal_end" name="tanggal_end" class="form-control" placeholder="Tanggal Akhir">
                                    <span id="tanggal_end_error" class="text-danger"></span>
                                </div>
                                <div class="col form-group text-center d-flex justify-content-center align-items-center">
                                    <button type="submit" id="btnExport" class="btn btn-primary">Export To Excel</button>
                                </div>
                            </div>
                        </form> -->
                    </div>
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
                            foreach ($berobatLuar as $pasien) : ?>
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
                                    <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                                        <td><a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/pasienDelete/') ?><?= $pasien->id ?>');"><i class="fa fa-trash"></i> Hapus</a></td>
                                    <?php endif; ?>
                                </tr>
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

    <!-- Validasi Form Sorting Data Start -->
    <script>
        document.getElementById("formSort").addEventListener("submit", function(event) {
            const tanggalStart = document.getElementById("tanggal_sort_awal").value;
            const tanggalEnd = document.getElementById("tanggal_sort_akhir").value;
            const tanggalStartError = document.getElementById("tanggal_sortAwal_error");
            const tanggalEndError = document.getElementById("tanggal_sortAkhir_error");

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
    <!-- Validasi Form Sorting Data End -->
    <script>
        flatpickr("#tanggal_start", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tanggal_end", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tanggal_sort_awal", {
            dateFormat: "Y-m-d",
        });
        flatpickr("#tanggal_sort_akhir", {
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