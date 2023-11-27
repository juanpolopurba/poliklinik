<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use \Mpdf\Mpdf;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Mpdf\HTMLParserMode;
use Mpdf\Output\Destination;

class Pdfgenerator extends CI_Controller
{
    public function generateSuratSakit($trxId)
    {
        $surat = $this->M_Clinic->getDataSuratSakit($trxId);
        $diagnosa = $this->M_Clinic->getDataById('tbl_diagnosa', 'trxId', $trxId);
        $ketDiagnosa = '';
        foreach ($diagnosa as $ketDiag) {
            $exp = explode(' + ', $ketDiag->KetDiagnosa);
            $ketDiagnosa = implode(', ', $exp);
        }
        $nama = '';
        $umur = '';
        $jk = '';
        $tglForm = '';
        $idShare = '';
        $posisi = '';
        $jumlahHari = '';
        $tglAwal = '';
        $tglAkhir = '';
        $namaDokter = '';
        foreach ($surat as $srt) {
            $date_time = new DateTime($srt->created_at);
            $date_time1 = new DateTime($srt->tglAwal);
            $date_time2 = new DateTime($srt->tglAkhir);
            // Ubah format tanggal
            $tglForm .= $date_time->format('d-m-Y');
            $tglAwal .= $date_time1->format('d-m-Y');
            $tglAkhir .= $date_time2->format('d-m-Y');
            $nama .= $srt->nama;
            $umur .= $srt->umur;
            $jk .= $srt->jk;
            $posisi .= $srt->posisi;
            $idShare .= $srt->idShare;
            $jumlahHari .= $srt->jumlahHari;
            $namaDokter .= $srt->created_by;
        }
        // Load data or generate dynamic data as needed
        $data = [
            'nama' => $nama,
            'umur' => $umur . ' Tahun',
            'jk' => $jk,
            'posisi' => $posisi,
            'idShare' => $idShare,
            'jumlahHari' => $jumlahHari,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'namaDokter' => $namaDokter,
            'tglSurat' => $tglForm,
            'diagnosa' => $ketDiagnosa
        ];
        $posisi = $data['posisi'];
        if (strlen($posisi) === 2) {
            $posisi = $posisi[0] . ' . ' . $posisi[1]; // Tambahkan spasi ekstra jika hanya dua karakter
        }
        // Load mPDF library
        $mpdf = new Mpdf();
        $mpdf->SetMargins(10, 10, 10, 10);
        $mpdf->SetTitle('Surat-Sakit-' . $idShare);
        $mpdf->AddPage('P', 'A4'); // Sesuaikan dengan jenis dan ukuran halaman yang Anda inginkan
        // Load PDF template
        $templateFilePath = APPPATH . 'third_party\Surat_sakit_TIV.pdf';
        $mpdf->SetSourceFile($templateFilePath);
        $tplIdx = $mpdf->ImportPage(1);
        $mpdf->UseTemplate($tplIdx);

        $marginLeft = 70 + 10;
        // Replace placeholders with dynamic content
        $mpdf->WriteHTML('<div style="position: absolute; top: 273px; left: 70mm; font-size: 14px; ">' . $data['nama'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 310px; left: 70mm; font-size: 14px; ">' . $data['umur'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 90.5mm; left: 70mm; font-size: 14px; ">' . $data['jk'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 100mm; left: 70mm; font-size: 14px;" >' . $posisi . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 109.5mm; left: 70mm; font-size: 14px; ">' . $data['idShare'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 118.3mm; left: 70mm; right: 10mm; font-size: 14px; ">' . $data['diagnosa'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 145.5mm; left: 106.8mm; font-size: 14px; font-weight: bold;">' . $data['jumlahHari'] . ' Hari</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 145.5mm; left: 165.5mm; font-size: 14px; font-weight: bold;">' . $data['tglAwal'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 151mm; left: 54mm; font-size: 14px; font-weight: bold;">' . $data['tglAkhir'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 188mm; left: 153mm; font-size: 14px; ">' . $data['tglSurat'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 224.5mm; left: 138mm; font-size: 14px; ">' . $data['namaDokter'] . ' )</div>');

        // Output the PDF to the browser
        $mpdf->Output('Surat-Sakit-' . $idShare . '.pdf', 'I');
    }

    public function generateSuratRujuk($trxId)
    {
        $surat = $this->M_Clinic->getDataSuratRujuk($trxId);
        $namDok = $this->M_Clinic->getDataById('tbl_pasien', 'trxId', $trxId);
        $obat = $this->M_Clinic->getResepByTrx($trxId);
        $ketObat = '';
        foreach ($obat as $obt) {
            $ketObat = $obt->KeteranganObt;
        }

        // Ambil Keterangan Diagnosa dari tbl_diagnosa
        $ketDiagnosa = '';
        foreach ($namDok as $nd) {
            $namaDokter = $nd->dokNama;
        }

        // Ambil Data Surat Rujuk dari tbl_surat_rujuk
        foreach ($surat as $srt) {
            $date_time = new DateTime($srt->created_at);
            $tglForm = $date_time->format('d-m-Y');
            $nama = $srt->nama;
            $tglLahir = $srt->tglLahir;
            $jk = $srt->jk;
            $diagnosis = $srt->diagnosis;
            $idShare = $srt->idShare;
            $permintaan = explode(' + ', $srt->pemeriksaan);
        }
        // Data Dinamis Untuk Surat Rujuk
        $data = [
            'nama' => $nama,
            'tglLahir' => $tglLahir,
            'jk' => $jk,
            'tglSurat' => $tglForm,
            'namaDokter' => $namaDokter,
            'diagnosa' => $diagnosis,
            'terapi' => $ketObat,
            'dokNama' => $namaDokter
        ];
        $posisi = $data['posisi'];
        if (strlen($posisi) === 2) {
            $posisi = $posisi[0] . ' . ' . $posisi[1];
        }
        // Load mPDF library
        $mpdf = new Mpdf();
        $mpdf->SetTitle('Surat-Rujukan-' . $idShare);
        $mpdf->AddPage('P', 'A4');
        // Load PDF template
        $templateFilePath = APPPATH . 'third_party\Surat_Rujukan_TIV.pdf';
        $mpdf->SetSourceFile($templateFilePath);
        $tplIdx = $mpdf->ImportPage(1);
        $mpdf->UseTemplate($tplIdx);

        // Replace placeholders with dynamic content
        $mpdf->WriteHTML('<div style="position: absolute; top: 69.6mm; left: 171mm; font-size: 16px; ">' . $data['tglSurat'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 109.3mm; left: 55mm; font-size: 16px; ">' . $data['nama'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 115.3mm; left: 55mm; font-size: 16px; ">' . $data['tglLahir'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 121mm; left: 55mm; font-size: 16px; ">' . $data['jk'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 183.2mm; left: 37mm; right: 5mm; font-size: 16px; ">' . $data['diagnosa'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 200.3mm; left: 62mm; right: 5mm; font-size: 16px; ">' . $data['terapi'] . '</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 268.4mm; left: 137mm;right: 5mm; font-size: 16px; ">' . $data['dokNama'] . ')</div>');
        $mpdf->WriteHTML('<div style="position: absolute; top: 140mm; left: 27mm; right: 5mm; font-size: 16px; ">1. ' . $permintaan[0] . '</div>');
        $top = 146;
        $x = 2;
        for ($i = 1; $i < count($permintaan); $i++) {
            $mpdf->WriteHTML('<div style="position: absolute; top: ' . $top . 'mm; left: 27mm; right: 5mm; font-size: 16px; ">' . $x . '. ' . $permintaan[$i] . '</div>');
            $top += 6;
            $x++;
        }

        // Output the PDF to the browser
        $mpdf->Output('Surat-Rujukan-' . $idShare . '.pdf', 'I');
    }

    // function suratSakitWord()
    // {
    //     $pathTemplate = FCPATH . 'assets/templateSurat/Surat_sakit_TIV.docx';
    //     $processor = new PhpOffice\PhpWord\TemplateProcessor($pathTemplate);

    //     $processor->setValues([
    //         'nama' => 'wewe',
    //         'umur' => '18',
    //         'jk' => 'PRIA',
    //         'posisi' => 'MAGANG',
    //         'idShare' => '061000',
    //         'diagnosa' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione quisquam, cupiditate omnis molestias odio reiciendis numquam enim labore ipsam sit nobis autem voluptatem dolores et reprehenderit quo modi molestiae rerum? Aut minus nobis hic quas nam laudantium tenetur accusantium quibusdam laboriosam optio nisi doloremque veritatis magnam, aspernatur consectetur dignissimos reiciendis assumenda nostrum harum ducimus odio neque sit aliquam ut? Deleniti velit qui iste. Atque quidem repellendus placeat doloremque exercitationem natus autem. Odio iste soluta, dolore doloremque rem dignissimos voluptatem amet explicabo vero quo distinctio illo quibusdam eligendi natus fugiat a quidem sed quaerat suscipit corrupti aut optio dicta. Harum nam voluptatibus rerum aut placeat nisi sint itaque quibusdam repellendus in quidem sequi illum, mollitia, voluptates impedit odio, tenetur est vero. Aliquid, ipsa veniam ullam odit voluptatibus sunt velit earum tenetur, blanditiis doloremque molestias, rerum laborum totam praesentium nihil. Itaque amet alias repellat sit tempora, deleniti fugiat optio ipsam suscipit officiis?',
    //         'tglAwal' => '061000',
    //         'tglAkhir' => '061000',
    //         'jumlahHari' => '061000',
    //         'tglSurat' => '061000',
    //         'namaDokter' => '061000',

    //     ]);

    //     $this->word->save($processor, 'php://output');
    // }
}
