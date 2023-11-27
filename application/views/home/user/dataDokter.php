<div class="px-4 pb-5 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-5">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA DOKTER</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <a href="<?= base_url('home/dashboardUser') ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                <i class="fas fa-house-user"></i> Dashboard
                            </button></a>
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                            <a type="button" class="btn btn-success tombolTambahData text-center fw-bold me-1 mb-3" data-bs-toggle="modal" data-bs-target="#inputDokter">
                                <i class='fas fa-plus-circle'></i> Tambah Data
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('/home/dataDokter') ?>" class="me-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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
    <table class="table table-hover table table-bordered text-center border border-dark" id="tbl_diagnosa" border="1">
        <thead>
            <tr>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NIK</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nomor Surat Izin Praktek</th>
                <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                    <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($allDokter as $dokter) : ?>
                <input type="hidden" name="idDokter" value="<?= $dokter->id; ?>">
                <tr>
                    <td>
                        <?= $no++ ?>
                    </td>
                    <td><?= $dokter->NIK; ?></td>
                    <td>
                        <?= $dokter->nama; ?>
                    </td>
                    <td><?= $dokter->ijinPraktek; ?></td>
                    <?php if ($login['roleId'] == 'SUPERUSER') : ?>
                        <td>
                            <!-- Button Triger Modal Edit Data obat Start-->
                            <button type="button" class="btn btn-sm btn-secondary fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#editDokter-<?= $dokter->id; ?>">
                                <i class="fa fa-edit"></i> Ubah Data
                            </button>
                            <!-- Button Triger Modal Edit Data obat End-->
                            <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/deleteDokter/') ?><?= $dokter->id ?>');"><i class="fa fa-trash"></i> Hapus</a>
                        </td>
                    <?php endif; ?>
                </tr>

                <!-- Static Backdrop Modal Edit Data Dokter Start -->
                <div class="modal fade" id="editDokter-<?= $dokter->id; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
                        <div class="modal-content">
                            <div class="modal-header">
                                <strong>
                                    <h5 class="modal-title" id="staticBackdropLabel">Edit Data Dokter</h5>
                                </strong>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('home/updateDataDokter/' . $dokter->id); ?>" method="post" id="formUser1" autocomplete="off">
                                    <div class="row mb-2">
                                        <div class="mb-2">
                                            <label for="NIK" class="form-label control-label">NIK</label>
                                            <input type="text" class="form-control" name="NIK" id="NIK" value="<?= $dokter->NIK; ?>" placeholder="Nomor Induk Kependudukan">
                                        </div>
                                        <div class="mb-2">
                                            <label for="nama" class="form-label control-label">Nama</label>
                                            <input type="text" class="form-control" name="nama" id="nama" value="<?= $dokter->nama; ?>" placeholder="Nama">
                                            <input type="hidden" name="created_at" id="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                                            <input type="hidden" name="created_by" id="created_by" value="<?= $login['nama']; ?>">
                                        </div>
                                        <div class="mb-2">
                                            <label for="ijinPraktek" class="form-label control-label">Nomor Surat Izin Praktek</label>
                                            <input type="text" name="ijinPraktek" id="ijinPraktek" class="form-control" value="<?= $dokter->ijinPraktek ?>" placeholder="Nomor Surat Izin Prakter">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUsers(event);"><i class='far fa-save'></i> Simpan Data</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Static Backdrop Modal Edit Data Dokter End -->
            <?php endforeach;
            // foreach $dokternosa
            ?>
        </tbody>
    </table>
    <!-- Modal Input Dokter START -->
    <div class="modal fade" id="inputDokter" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Dokter</h5>
                    </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('home/inputDataDokter'); ?>" method="post" id="formUser" autocomplete="off">
                        <div class="row mb-2">
                            <div class="mb-2">
                                <label for="NIK" class="form-label control-label">NIK</label>
                                <input type="text" name="NIK" id="NIK" class="form-control" placeholder="Nomor Induk Kependudukan">
                            </div>
                            <div class="mb-2">
                                <label for="nama" class="form-label control-label">Nama</label>
                                <input type="text" name="nama" id="nama" class="form-control" placeholder="Nama">
                                <input type="hidden" name="created_at" id="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                            </div>
                            <div class="mb-2">
                                <label for="ijinPraktek" class="form-label control-label">Nomor Surat Izin Praktek</label>
                                <input type="text" name="ijinPraktek" id="ijinPraktek" class="form-control" placeholder="Nomor Surat Izin Prakter">
                                <input type="hidden" name="created_by" id="created_by" class="form-control" value="<?= $login['nama'] ?>">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event);"><i class='fas fa-plus-circle'></i> Tambah Data</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Input Dokter END -->
</div>

<script>
    $(document).ready(function() {
        $("#tbl_diagnosa").DataTable({
            order: [],
            columnDefs: [{
                targets: "no-sort",
                orderable: false,
            }, ],
        });
    });
</script>
<script>
    function submitResultUsers(e) {
        e.preventDefault();
        Swal.fire({
            title: "Apakah Anda Yakin?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#198754",
            cancelButtonColor: "#DC3545",
            confirmButtonText: "Ya, Simpan!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formUser1").submit();
            }
        });
    }
</script>
</body>


</html>