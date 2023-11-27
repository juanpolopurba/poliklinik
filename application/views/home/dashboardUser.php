<div class="container-fluid px-4 py-3">
    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors();
    if (isset($strDiagnosa)) {
        var_dump($strDiagnosa);
    }
    ?>
    <div class="row mb-3 justify-content-center">
        <h1 class="text-center">ANTRIAN PASIEN</h1>
        <div class="col">
            <a href="<?= base_url('home/dashboardUser') ?>" class="mx-1"><button type="button" class="btn btn-primary text-center fw-bold">
                    <i class="fa fa-retweet"></i> Refresh
                </button></a>
        </div>
        <div class="col-auto">

        </div>
        <div class="col text-end">
            <a href="<?= base_url('home/inputDataBerobatLuar'); ?>" class="btn btn-success mb-1 fw-bold"><i class='fas fa-plus-circle'></i> Input Data Berobat Luar</a>
            <a href="<?= base_url('home/inputDataPasien'); ?>"><button type="button" class="btn btn-success text-center fw-bold mb-1">
                    <i class='fas fa-plus-circle'></i> Input Data Pasien
                </button>
            </a>
        </div>
        <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_inputDataPasien" border="1">
            <thead>
                <tr>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NIK</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Departemen</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Tanggal Berobat</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Dokter</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Status</th>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                $hariIni = date("Y-m-d");
                foreach ($queryPasienTbl as $pasien) : ?>
                    <!-- IF sortir pasien berdasarkan tglRegis untuk pembuatan tabel antrian -->
                    <?php if ($pasien->status == 'Proses' || $pasien->status == 'Selesai Pemeriksaan') : ?>
                        <input type="hidden" name="idPasien" value="<?= $pasien->idPasien; ?>">
                        <input type="hidden" name="trxId" value="<?= $pasien->trxId; ?>">
                        <tr>
                            <td>
                                <?php echo $i++ ?>
                            </td>

                            <td>
                                <?php echo $pasien->id_share ?>
                            </td>
                            <td>
                                <?php echo $pasien->nama ?>
                            </td>
                            <td>
                                <?php echo $pasien->posisi ?>
                            </td>
                            <td>
                                <?php echo $pasien->tglRegis ?>
                            </td>
                            <td>
                                Dr. <?php echo $pasien->dokNama ?>
                            </td>
                            <td class="h5">
                                <?php if ($pasien->status == 'Proses') : ?>
                                    <button class="btn btn-sm btn-warning fw-bold mb-1">Proses</button>
                                <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                    <button class="btn btn-sm btn-success fw-bold mb-1"><?= $pasien->status; ?></button>
                                <?php else : ?>
                                    <button class="btn btn-sm btn-info fw-bold mb-1"><?= $pasien->status; ?> <i class="fas fa-check"></i> </button>
                                <?php endif; //endif button status pasien 
                                ?>
                                <?php if ($pasien->diagnosa == 'Y') { ?>
                                    <button class="btn btn-sm btn-info fw-bold mb-1">Diagnosa <i class="fas fa-check"></i> </button>
                                <?php } else { ?>
                                    <button class="btn btn-sm btn-danger fw-bold mb-1">Diagnosa <i class="fas fa-times"></i> </button>
                                <?php } ?>
                            </td>
                            <td>
                                <!-- Percabangan : role id user = dokter/admin START-->
                                <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>
                                    <!-- Button Triger Modal Data Pasien Start -->
                                    <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>

                                    <!-- Percabangan : pasien telah didiagnosa atau belum START -->
                                    <?php if ($pasien->diagnosa !== 'Y') : ?>
                                        <!-- Button Triger Modal Edit Data Pasien Start-->
                                        <a href="<?= base_url('home/editDataPasien/') ?><?= $pasien->idPasien; ?>" class="btn btn-sm btn-secondary fw-bold mb-1"><i class="fa fa-edit"></i> Ubah Data</a>
                                        <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/pasienDelete/') ?><?= $pasien->idPasien ?>');"><i class="fa fa-trash"></i> Hapus</a>
                                    <?php endif; //endif button edit dan hapus pasien 
                                    ?>
                                    <!-- Percabangan : pasien telah didiagnosa atau belum END -->

                                <?php } elseif ($login['roleId'] == 'DOKTER') { ?>

                                    <!-- percabangan : status pasien = selesai pengobatan -->
                                    <?php if ($pasien->status == 'Selesai Pengobatan') : ?>
                                        <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>
                                    <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                        <a href="<?= base_url('home/dataBerobat/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-user"></i> Data Pasien</a>
                                    <?php else : ?>
                                        <a href="<?= base_url('home/inputDiagnosa/' . $pasien->trxId); ?>" class="btn btn-sm btn-primary fw-bold mb-1"><i class="fa fa-file-medical"></i> Diagnosa & Resep</a>
                                        <a href="<?= base_url('home/tombolProses/' . $pasien->trxId); ?>" class="btn btn-sm btn-success fw-bold mb-1">Selesaikan Pemeriksaan</a>
                                    <?php endif; //endif status = selesai pengobatan 
                                    ?>
                                    <!-- percabangan : status pasien = selesai pengobatan -->

                                <?php } else { ?>
                                    <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                                <?php } //endif role id = dokter/admin 
                                ?>
                                <!-- Percabangan : role id user = dokter/admin END-->
                            </td>
                        </tr>
                    <?php endif; //Endif sortir pasien berdasarkan tglRegis untuk pembuatan tabel antrian
                    ?>
                <?php endforeach;
                // foreach $queryPasienTbl 
                ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>
<script>
    $(document).ready(function() {
        $("#tbl_inputDataPasien").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
</script>

</body>


</html>