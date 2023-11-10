<div class="container-fluid px-4 py-4">
    <div class="py-0 d-inline">
        <div class="row mb-3 justify-content-center">
            <div class="col">
            </div>
            <div class="col-lg-4">
                <div class="card title-data border-0">
                    <div class="card-header bg-white">
                        <h1 class="text-center">ANTRIAN PASIEN</h1>
                    </div>
                    <div class="card-footer d-flex justify-content-center bg-white">
                    </div>
                </div>
            </div>
            <div class="col">
            </div>
        </div>
    </div>

    <?php echo $this->session->flashdata('message') ?>
    <?php echo validation_errors(); ?>
    <div class="row">

        <div class="col tabel-antrian ">
            <table class="table-hover table table-bordered text-center boder border-dark" id="tbl_antrianPasien" border="1">
                <thead>
                    <tr>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">No</th>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">NIK</th>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Nama</th>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Departemen</th>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Tanggal Berobat</th>
                        <th class="no-sort bg-primary text-white text-center align-middle border border-dark">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $hariIni = date("Y-m-d");
                    $AntrianPasien = false;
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
                                <td class="h5" id="status-<?= $pasien->trxId; ?>">
                                    <?php //live button status pasien start
                                    if ($pasien->status == 'Proses') : ?>
                                        <button class="btn btn-sm btn-warning fw-bold mb-1">Proses</button>
                                    <?php elseif ($pasien->status == 'Selesai Pemeriksaan') : ?>
                                        <button class="btn btn-sm btn-success fw-bold mb-1"><?= $pasien->status; ?></button>
                                    <?php else : ?>
                                        <button class="btn btn-sm btn-info fw-bold mb-1"><?= $pasien->status; ?> <i class="fas fa-check"></i> </button>
                                    <?php endif; //live button status pasien end
                                    ?>
                                </td>
                            </tr>
                        <?php
                            $AntrianPasien = true;
                        endif; ?>
                        <!-- Endif sortir pasien berdasarkan tglRegis untuk pembuatan tabel antrian -->
                    <?php endforeach;
                    // foreach $queryPasienTbl 
                    ?>
                    <?php if (!$AntrianPasien) : ?>
                        <tr>
                            <td colspan="6">
                                <h3>TIDAK ADA ANTRIAN PASIEN</h3>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    flatpickr("#tglRegis", {
        dateFormat: "Y-m-d", // Format tanggal yang diinginkan
    });
</script>

<script>
    function updateTable() {
        fetch('<?= base_url('home/getAllDataPasien'); ?>')
            .then(response => response.json())
            .then(data => {
                // Pastikan bahwa data.queryPasienTbl adalah array sebelum menggunakan forEach
                if (data.queryPasienTbl && Array.isArray(data.queryPasienTbl)) {
                    const tableBody = document.querySelector('#tbl_antrianPasien tbody');
                    tableBody.innerHTML = '';

                    data.queryPasienTbl.forEach((pasien, index) => {
                        const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${pasien.id_share}</td>
                            <td>${pasien.nama}</td>
                            <td>${pasien.posisi}</td>
                            <td>${pasien.tglRegis}</td>
                            <td class="h5" id="status-${pasien.trxId}">
                                <button class="btn btn-sm btn-warning fw-bold mb-1">${pasien.status} <i class="fas fa-check"></i></button>
                            </td>
                        </tr>
                    `;
                        tableBody.innerHTML += row;
                    });
                } else {
                    console.error('Data.queryPasienTbl is not a valid array:', data);
                }
            })
            .catch(error => {
                console.error('Error updating table:', error);
            });
    }

    updateTable();

    setInterval(updateTable, 5000);
</script>

</body>

</html>