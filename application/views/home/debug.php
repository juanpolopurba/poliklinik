<!DOCTYPE html>
<html>

<body>
    <?php print_r($idDiagnosa); ?>
    <form method="post"> <!-- Tambahkan form element dengan method POST -->
        <input type="text" list="data" name="Diagnosa[]">
        <datalist id="data">
            <option value="Diagnosa 1" data-id="1">
            <option value="Diagnosa 2" data-id="2">
            <option value="Diagnosa 3" data-id="3">
        </datalist>
        <button type="submit" name="simpan">Simpan</button>
    </form> <!-- Tutup form element -->
    <?php
    if (isset($_POST['simpan'])) {
        $Diagnosa = $_POST['Diagnosa'];
        var_dump($Diagnosa);
    }
    ?>
</body>

</html>