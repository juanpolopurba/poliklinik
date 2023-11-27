<?php echo $this->session->flashdata('message') ?>
<?php echo validation_errors(); ?>
<div class="container py-5">
    <?php foreach ($berobatLuar as $pasien) : ?>
        <form id="formUser" action="<?= base_url() . '/home/updateDataBerobatLuar/' . $pasien->trxId ?>" method="POST" enctype="multipart/form-data">
            <!-- Start Left Form -->
            <div class="container">
                <div class="col">
                    <div class="text-center">
                        <span class="h2">Edit Laporan Berobat Luar </span>
                        <hr>
                    </div>
                    <div class="row">
                        <div class="row">
                            <div class="col">
                                <div class="mb-2">
                                    <label for="idShare" class="form-label">ID SHARE</label>
                                    <input type="text" name="idShare" id="idShare" class="form-control" value="<?= $pasien->idShare; ?>" readonly>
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
                                <div class=" mb-2">
                                    <label for="created_by" class="form-label control-label">PETUGAS INPUT DATA</label>
                                    <input type="text" class="form-control" id="created_by" name="created_by" value="<?= $pasien->created_by ?>" readonly>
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
                                    $pecahObt = explode(' + ', $pasien->obat);
                                    if (count($pecahObt) >= 2) {
                                        $obat = implode(', ', $pecahObt);
                                    }
                                    ?>
                                    <label for="dokNama" class="form-label">NAMA DOKTER</label>
                                    <input type="text" name="dokNama" id="dokNama" class="form-control" value="<?= $pasien->namaDokter; ?>">
                                </div>
                                <div class="mb-2">
                                    <label for="keterangan" class="form-label">KETERANGAN BEROBAT</label>
                                    <input type="text" name="keterangan" id="keterangan" class="form-control" value="<?= $pasien->keterangan ?>">
                                </div>
                                <div class="mb-2">
                                    <label for="diagnosa" class="form-label">DIAGNOSA</label>
                                    <input type="text" name="diagnosa" id="diagnosa" class="form-control" value="<?= count($pecah) >= 2 ? $diagnosis : $pasien->diagnosa ?>" placeholder="Masukan Diagnosa">
                                </div>
                                <div class="mb-2">
                                    <label for="therapi" class="form-label">OBAT YANG DIBERIKAN</label>
                                    <input type="text" name="therapi" id="therapi" class="form-control" value="<?= count($pecahObt) >= 2 ? $obat : $pasien->obat ?>" placeholder="Masukan Nama Obat">
                                </div>

                                <div class="float-end py-5">
                                    <a class="btn btn-danger fw-bold mx-2" href="<?= base_url('home/laporanBerobatLuar')  ?>"><i class="fas fa-times"></i> Tutup</a>
                                    <button type="submit" class="btn btn-success fw-bold" onclick="submitResultUser(event)">Simpan Perubahan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endforeach; ?>
</div>
<script>
    // Start Multitag Data Diagnosa 
    var input = document.querySelector('input[id=diagnosa]')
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
    });
    // End Multitag Data Diagnosa 
    // Start Multitag Obat
    var input = document.querySelector('input[id=therapi]')
    var tagify = new Tagify(input)
    // End Multitag Obat
</script>

</body>


</html>