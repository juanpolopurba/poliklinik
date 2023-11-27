<div class="px-4 container-fluid">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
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
                        <a href="<?= base_url('home/dashboardUser') ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                <i class="fas fa-house-user"></i> Dashboard
                            </button></a>
                        <a href="<?= base_url('/home/dataLaporan') ?>" class="me-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
                                <i class="fa fa-retweet"></i> Refresh
                            </button></a>
                        <button type="button" class="btn btn-info text-center fw-bold" data-bs-toggle="modal" data-bs-target="#modalTopDiagnosa">
                            <i class="fas fa-file-alt"></i> Top 10 Diagnosa
                        </button>
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>
    <div class="content">
        <div class="card mb-5" id="card_tblLaporan">
            <div class="card-header align-items-center">
                <div class="row row-col-3">
                    <div class="col title-card">
                        <h4>DATA PASIEN POLIKLINIK</h4>
                    </div>
                    <div class="col me-1">

                    </div>
                    <div class="col text-end">
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                            <form action="<?= base_url('home/generateExcel'); ?>" method="POST" id="formExportRange">
                                <div class="row d-flex-inline align-items-center">
                                    <div class="col form-group my-1">
                                        <!-- <label for="tanggal_start" class="form-label">Tanggal Awal:</label> -->
                                        <input type="date" id="tanggal_start" name="tanggal_start" class="form-control" placeholder="Tanggal Awal">
                                        <span id="tanggal_start_error" class="text-danger"></span>
                                    </div>
                                    <div class="col form-group my-1">
                                        <!-- <label for="tanggal_end" class="form-label">Tanggal Akhir:</label> -->
                                        <input type="date" id="tanggal_end" name="tanggal_end" class="form-control" placeholder="Tanggal Akhir">
                                        <span id="tanggal_end_error" class="text-danger"></span>
                                    </div>
                                    <div class="col form-group text-center d-flex justify-content-center align-items-center">
                                        <button type="submit" id="btnExport" class="btn btn-primary">Export To Excel</button>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table custom-table table-hover border-dark" id="tbl_laporan">
                        <thead>
                            <tr class="text-center">
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">NO</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Tanggal</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Waktu</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Department</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Nama</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Usia</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Perusahaan</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Jenis Kelamin</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Keterangan Berobat</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Keluhan</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Keterangan Pasien</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle col-w-2">Diagnosa</th>
                                <th scope="col" class="no-sort text-center border border-dark bg-primary text-white align-middle">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($laporanPasien as $pasien) : //foreach data Laporan Pasien Start
                                $dateString = $pasien->created_at;
                                $jam = substr($dateString, 11, 2);
                                $menit = substr($dateString, 14, 2);
                                $waktu = $jam . ':' . $menit;

                                $suhu = $pasien->suhuBdn;
                                $tensi = $pasien->tensi_drh;
                                $ketPasien = 'TD : ' . $tensi . ' SB : ' . $suhu . ' C';
                            ?>
                                <?php if (empty($pasien)) : ?>
                                    <tr>
                                        <td> Tidak Ada Data Laporan Pasien</td>
                                    </tr>
                                <?php else : ?>
                                    <tr class="text-center">
                                        <td><?= $no++; ?></td>
                                        <td><?= $pasien->tglRegis; ?></td>
                                        <td><?= $waktu; ?></td>
                                        <td><?= $pasien->posisi; ?></td>
                                        <td><?= $pasien->nama; ?></td>
                                        <td><?= $pasien->umur; ?></td>
                                        <td>PT. TIRTA INVESTAMA</td>
                                        <td><?= $pasien->Jk; ?></td>
                                        <td><?= $pasien->ketBerobat; ?></td>
                                        <td style="max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $pasien->keluhan; ?></td>
                                        <td><?= $ketPasien ?></td>
                                        <td><?= $pasien->KetDiagnosa ?></td>
                                        <td><a href="<?= base_url('home/laporanByTrx/' . $pasien->trxId); ?>" class="btn btn-sm btn-info fw-bold"><i class="fas fa-notes-medical text-center"></i> Data Pasien</a></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Modal TOP 10 Diagnosa Start -->
        <div class="modal fade" id="modalTopDiagnosa" tabindex="-1" aria-labelledby="modalTopDiagnosaLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="<?= base_url('home/cetakTopDiagnosa'); ?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTopDiagnosaLabel">TOP 10 DIAGNOSA</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="input-group mb-3">
                                <input type="month" class="form-control" name="topDiagnosa" id="topDiagnosa1" placeholder=" Pilih Bulan" aria-label="topDiagnosa1" aria-describedby="buttonTopDiagnosa">
                            </div>
                            <!-- Tabel untuk menampilkan data Top 10 Diagnosa -->
                            <table class="table-hover table table-bordered text-center border border-dark" id="tbl_topTen">
                                <thead>
                                    <tr>
                                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Diagnosa</th>
                                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Jumlah Terdiagnosa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data akan dimuat secara dinamis melalui AJAX -->
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Cetak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modal TOP 10 Diagnosa End -->
    </div>
    <!-- Tabel TOP 10 Diagnosa Start -->
    <script>
        $(document).ready(function() {
            $('#topDiagnosa1').on('change', function() {
                // Ambil nilai bulan dari input
                var selectedMonth = $(this).val();

                // Kirim permintaan AJAX ke server untuk mendapatkan data Top 10 Diagnosa
                $.ajax({
                    url: '<?= base_url('home/getTopDiagnosa'); ?>',
                    type: 'post',
                    data: {
                        selectedMonth: selectedMonth
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Bersihkan isi tabel sebelum memasukkan data baru
                        $('#tbl_topTen tbody').empty();

                        // Masukkan data baru ke dalam tabel
                        for (var i = 0; i < response.length; i++) {
                            var row = '<tr>' +
                                '<td>' + (i + 1) + '</td>' +
                                '<td>' + response[i].diagnosis + '</td>' +
                                '<td>' + response[i].total + '</td>' +
                                '</tr>';
                            $('#tbl_topTen tbody').append(row);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <!-- Tabel TOP 10 Diagnosa End -->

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
            $("#tbl_laporan").DataTable({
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