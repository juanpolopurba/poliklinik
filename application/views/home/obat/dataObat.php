<div class="px-4 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-3">
                <div class="card title-data border-0    ">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA OBAT</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url('/home/dataObat') ?>" class="mx-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
                                <i class="fa fa-retweet"></i> Refresh
                            </button></a>
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                            <a type="button" class="btn btn-success tombolTambahData text-center fw-bold mb-3" href="<?= base_url('home/tambahDataObat'); ?>">
                                <i class='fas fa-plus-circle'></i> Input Data Obat
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_obat" border="1">
        <thead>
            <tr>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Obat</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Jenis Obat</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Stok</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Keterangan</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Kadaluarsa</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($allObat as $obat) : ?>
                <input type="hidden" name="idPasien" value="<?= $obat->IdObt; ?>">
                <tr>
                    <td>
                        <?php echo $i++ ?>
                    </td>

                    <td>
                        <?php echo $obat->NamaObt; ?>
                    </td>
                    <td>
                        <?php echo $obat->JenisObt; ?>
                    </td>
                    <td>
                        <?php echo $obat->Stok; ?>
                    </td>
                    <td>
                        <?php echo $obat->KeteranganObt; ?>

                    </td>
                    <td>
                        <?= $obat->Exp; ?>
                    </td>

                    <td>
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>
                            <!-- Button Triger Modal Edit Data obat Start-->
                            <a class="btn btn-sm btn-secondary fw-bold mb-1" href="<?= base_url('home/editObat/') . $obat->IdObt; ?>"><i class="fa fa-edit"></i> Ubah Data</a>
                            <!-- Button Triger Modal Edit Data obat End-->
                            <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/deleteDataObat/') ?><?= $obat->IdObt ?>');"><i class="fa fa-trash"></i> Hapus</a>
                        <?php } elseif ($login['roleId'] == 'DOKTER') { ?>
                            <!-- Button Triger Modal Data Pasien Start -->
                            <button type="button" class="btn btn-sm btn-primary fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $obat->IdObt; ?>">
                                <i class="fas fa-pills"></i> Data Obat
                            </button>
                            <!-- Button Triger Modal Data obat End-->
                        <?php } else { ?>
                            <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                        <?php } ?>
                    </td>
                </tr>

                <!-- Static Backdrop Modal Data Obat Start -->
                <div class="modal fade" id="staticBackdrop<?= $obat->IdObt; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <strong>
                                    <h5 class="modal-title" id="staticBackdropLabel">Data Obat | <?= date("Y-m-d / H:i:s"); ?></h5>
                                </strong>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="IdObt" class="form-label control-label">ID SHARE</label>
                                                <input type="text" name="IdObt" class="form-control" id="IdObt" autocomplete="off" value="<?= $obat->IdObt ?>" onkeypress='return event.charCode >=48 && event.charCode <=57' disabled>
                                            </div>
                                            <div class=" mb-3">
                                                <label for="NamaObt" class="form-label control-label">Nama Obat</label>
                                                <input type="text" name="NamaObt" class="form-control" id="NamaObt" autocomplete="off" value="<?= $obat->NamaObt ?>" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label for="JenisObt" class="form-label control-label">Jenis Obat</label>
                                                <div class="mb-3">
                                                    <select class="form-select" name="JenisObt" disabled>
                                                        <option value="" disabled>Pilih Role</option>
                                                        <option value="TABLET" <?= $obat->JenisObt == 'TABLET' ? 'selected' : 'disabled' ?>>TABLET</option>
                                                        <option value="KAPSUL" <?= $obat->JenisObt == 'KAPSUL' ? 'selected' : 'disabled' ?>>KAPSUL</option>
                                                        <option value="SIRUP" <?= $obat->JenisObt == 'SIRUP' ? 'selected' : 'disabled' ?>>SIRUP</option>
                                                        <option value="SUNTIK" <?= $obat->JenisObt == 'SUNTIK' ? 'selected' : 'disabled' ?>>SUNTIK</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class=" mb-3">
                                                <label for="created_at" class="form-label control-label">Tanggal Input Data</label>
                                                <input type="text" class="form-control" id="created_at" name="created_at" value="<?= $obat->created_at ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="Stok" class="form-label control-label">Stok Obat</label>
                                                <input type="text" name="Stok" class="form-control" id="Stok" autocomplete="off" value="<?= $obat->Stok; ?>" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label for="KeteranganObt" class="form-label control-label">Keterangan Obat</label>
                                                <input type="text" name="KeteranganObt" class="form-control" id="KeteranganObt" autocomplete="off" value="<?= $obat->KeteranganObt; ?>" disabled>
                                            </div>
                                            <div class=" mb-3">
                                                <label for="Exp" class="form-label control-label">Tanggal Kadaluarsa</label>
                                                <input type="text" class="form-control" id="Exp" name="Exp" value="<?= $obat->Exp; ?>" disabled>
                                            </div>
                                            <div class=" mb-3">
                                                <label for="created_by" class="form-label control-label">Petugas Input Data</label>
                                                <input type="text" class="form-control" id="created_by" name="created_by" value="<?= $obat->created_by ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Static Backdrop Modal Data Obat End -->

                <!-- Static Backdrop Modal Edit Data Obat PETUGAS Start -->
                <div class="modal fade" id="staticBackdrop<?= $obat->IdObt; ?>edit" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <strong>
                                    <h5 class="modal-title" id="staticBackdropLabel">Edit Data Obat | <?= date("Y-m-d / H:i:s") ?></h5>
                                </strong>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('home/updateDataObat'); ?>" id="formUser" method="post">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="NamaObt" class="form-label control-label">Nama Obat</label>
                                                <input type="text" name="NamaObt" class="form-control" id="NamaObt" autocomplete="off" value="<?= $obat->NamaObt ?>">
                                                <input type="hidden" name="IdObt" class="form-control" id="IdObt" autocomplete="off" value="<?= $obat->IdObt ?>">
                                                <input type="hidden" name="update_at" id="update_at" value="<?= date("Y-m-d H:i:s"); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="JenisObt" class="form-label control-label">Jenis Obat</label>
                                                <div class="mb-3">
                                                    <select class="form-select" name="JenisObt">
                                                        <option value="">Pilih Role</option>
                                                        <option value="TABLET" <?= $obat->JenisObt == 'TABLET' ? 'selected' : '' ?>>TABLET</option>
                                                        <option value="KAPSUL" <?= $obat->JenisObt == 'KAPSUL' ? 'selected' : '' ?>>KAPSUL</option>
                                                        <option value="SIRUP" <?= $obat->JenisObt == 'SIRUP' ? 'selected' : '' ?>>SIRUP</option>
                                                        <option value="SUNTIK" <?= $obat->JenisObt == 'SUNTIK' ? 'selected' : '' ?>>SUNTIK</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class=" mb-3">
                                                <label for="Exp" class="form-label control-label">Tanggal Kadaluarsa</label>
                                                <input type="text" class="form-control" id="Exp" name="Exp" value="<?= $obat->Exp; ?>">
                                            </div>
                                            <div class=" mb-3">
                                                <label for="created_by" class="form-label control-label">Petugas Input Data</label>
                                                <input type="text" class="form-control" id="created_by" name="created_by" value="<?= $obat->created_by ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="Stok" class="form-label control-label">Stok Obat</label>
                                                <input type="text" name="Stok" class="form-control" id="Stok" autocomplete="off" value="<?= $obat->Stok; ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for="KeteranganObt" class="form-label control-label">Keterangan Obat</label>
                                                <input type="text" name="KeteranganObt" class="form-control" id="KeteranganObt" autocomplete="off" value="<?= $obat->KeteranganObt; ?>">
                                            </div>

                                            <div class="mb-3">
                                                <label for="created_at" class="form-label control-label">Tanggal Input Data</label>
                                                <input type="text" class="form-control" id="created_at" name="created_at" value="<?= $obat->created_at ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label for=" petugasKlinik" class="form-label control-label">Petugas Poliklinik</label>
                                                <input type="text" name="petugasKlinik" class="form-control" id="petugasKlinik" value="<?= $login['nama'] ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);">Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Static Backdrop Modal Edit Data Obat PETUGAS End -->
            <?php endforeach;
            // foreach $queryPasienTbl 
            ?>

        </tbody>

    </table>
</div>

<!-- Tanggal versi faltpick start -->
<script>
    flatpickr("#Exp", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
    flatpickr("#created_at", {
        dateFormat: "Y-m-d H:i:s", // Format tanggal yang diinginkan
    });
</script>
<!-- Tanggal versi faltpick end -->

<script>
    $(document).ready(function() {
        $("#tbl_obat").DataTable({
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