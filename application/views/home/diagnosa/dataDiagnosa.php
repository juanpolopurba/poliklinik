<div class="px-4 container-fluid">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-5">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">DATA DIAGNOSA</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                        <?php if ($login['roleId'] == 'DOKTER') : ?>
                            <a href="<?= base_url('home/dashboardDokter') ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                    <i class="fas fa-house-user"></i> Dashboard
                                </button></a>
                        <?php else : ?>
                            <a href="<?= base_url('home/dashboardUser') ?>" class="mx-1"><button type="button" class="btn btn-info tombolTambahData text-center fw-bold">
                                    <i class="fas fa-house-user"></i> Dashboard
                                </button></a>
                        <?php endif; ?>
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') : ?>
                            <a type="button" class="btn btn-success tombolTambahData text-center fw-bold mb-3 me-1" data-bs-toggle="modal" data-bs-target="#inputDiagnosa">
                                <i class='fas fa-plus-circle'></i> Input Data Diagnosa
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('/home/dataDiagnosa') ?>" class="me-1"><button type="button" class="btn btn-primary tombolTambahData text-center fw-bold">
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
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama Diagnosa</th>
                <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Aksi</th>

            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($diagnosa as $diag) : ?>
                <tr>
                    <td>
                        <?php echo $no++ ?>
                    </td>

                    <td>
                        <?php echo $diag->KetDiagnosa; ?>
                    </td>
                    <td>
                        <?php if ($login['roleId'] == 'ADMIN' || $login['roleId'] == 'SUPERUSER') { ?>
                            <a href="<?= base_url('home/updateDataDiagnosa/' . $diag->IdDiagnosa); ?>" class="btn btn-sm btn-secondary fw-bold mb-1"><i class="fa fa-edit"></i> Ubah Data</a>
                            <a class="btn btn-sm btn-danger fw-bold mb-1" onclick="deleteResult('<?= base_url('home/deleteDataDiagnosa/') ?><?= $diag->IdDiagnosa ?>');"><i class="fa fa-trash"></i> Hapus</a>
                        <?php } elseif ($login['roleId'] == 'DOKTER') { ?>
                            <!-- Button Triger Modal Data Pasien Start -->
                            <button type="button" class="btn btn-sm btn-info fw-bold mb-1" data-bs-toggle="modal" data-bs-target="#DataObatDokter-<?= $diag->IdDiagnosa; ?>">
                                <i class="fas fa-diagnoses"></i> Data Diagnosa
                            </button>
                            <!-- Button Triger Modal Data obat End-->
                        <?php } else { ?>
                            <button type="button" class="btn btn-sm btn-danger fw-bold">TIDAK ADA HAK AKSES !</button>
                        <?php } ?>
                    </td>
                </tr>
            <?php endforeach;
            // foreach $diagnosa
            ?>
        </tbody>
    </table>
    <?= $this->pagination->create_links(); ?>
    <!-- Modal Input Diagnosa START -->
    <div class="modal fade" id="inputDiagnosa" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <strong>
                        <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Diagnosa</h5>
                    </strong>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('home/inputDataDiagnosa'); ?>" method="post" id="formInputDiagnosa">
                        <div class="row mb-2">
                            <div class="mb-2">
                                <label for="KetDiagnosa" class="form-label control-label">Nama Diagnosa</label>
                                <input type="text" name="KetDiagnosa" id="KetDiagnosa" class="form-control" placeholder='Format : "Kode Diagnosa" - "Nama Diagnosa"'>
                                <input type="hidden" name="created_at" id="created_at" value="<?= date("Y-m-d H:i:s"); ?>">
                            </div>
                            <div class="mb-2">
                                <label for="kategori" class="form-label control-label">Kategori
                                </label>
                                <select class="form-select" name="kategori">
                                    <option value="">Pilih Kategori Diagnosa</option>
                                    <?php foreach ($kategori as $ktg) : ?>
                                        <option value="<?= $ktg->kategori; ?>"><?= $ktg->kategori; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label for="created_by" class="form-label control-label">Petugas Input Data</label>
                                <input type="text" name="created_by" id="created_by" class="form-control" value="<?= $login['nama'] ?>" readonly>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-danger fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultDiagnosaInpt(event);"><i class='fas fa-plus-circle'> </i> Tambah Data</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Input Diagnosa END -->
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

    function submitResultDiagnosaInpt(e) {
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
                document.getElementById("formInputDiagnosa").submit();
            }
        });
    }

    function submitResultDiagnosaEdt(e) {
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
                document.getElementById("formEditDiagnosa").submit();
            }
        });
    }
</script>
</body>


</html>