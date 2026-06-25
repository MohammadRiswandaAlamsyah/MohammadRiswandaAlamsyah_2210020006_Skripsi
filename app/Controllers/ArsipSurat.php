<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ArsipSuratModel;
use CodeIgniter\HTTP\ResponseInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class ArsipSurat extends BaseController
{
    public function index()
    {
        $model = new ArsipSuratModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                arsip_surat.*,
                surat_masuk.nomor_surat,
                surat_masuk.pengirim,
                surat_masuk.file_surat,
                surat_masuk.qr_code,
                penginputan_disposisi_surat.ditujukan_ke,
                penginputan_disposisi_surat.tanggal_disposisi,
                penginputan_disposisi_surat.instruksi
            ')
            ->join(
                'surat_masuk',
                'surat_masuk.id_surat = arsip_surat.id_surat'
            )
            ->join(
                'penginputan_disposisi_surat',
                'penginputan_disposisi_surat.id_disposisi = arsip_surat.id_disposisi',
                'left'
            );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'arsip_surat.id_arsip'
            );
        }

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'arsip_surat.tanggal_arsip >=',
                    $tanggal_awal
                )
                ->where(
                    'arsip_surat.tanggal_arsip <=',
                    $tanggal_akhir
                );
        }

        $data['arsip_surat'] = $query
        ->orderBy(
            'arsip_surat.id_arsip',
            'ASC'
        )
        ->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        
        return view("arsip_surat/tampil", $data);
    }

    public function create()
    {
        $surat_masukModel = new \App\Models\SuratMasukModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['surat_masuk'] = $surat_masukModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view('arsip_surat/tambah', $data);
    }

    public function store()
    {
        $model = new ArsipSuratModel();
            $data = [
                "id_surat" => $this->request->getPost('id_surat'),
                "tanggal_arsip" => $this->request->getPost('tanggal_arsip'),
                "keterangan" => $this->request->getPost('keterangan'),
                "id_disposisi" => $this->request->getPost('id_disposisi'),
            ];
        $model->save($data);

        $suratModel = new \App\Models\SuratMasukModel();

        $suratModel->update(
            $this->request->getPost('id_surat'),
            [
                'tracking_status' =>
                'ARSIP SURAT'
            ]
        );


        return redirect()->to('arsip_surat')->with('success', "Data Arsip Surat Berhasil Ditambahkan!");
    }

    public function edit($id){
        $arsip_suratModel = new \App\Models\ArsipSuratModel();
        $surat_masukModel = new \App\Models\SuratMasukModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['arsip_surat'] = $arsip_suratModel->find($id);
        $data['surat_masuk'] = $surat_masukModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view("arsip_surat/edit", $data);
    }

    public function update($id){
        $model = new ArsipSuratModel();
            $data = [
                "id_surat" => $this->request->getPost('id_surat'),
                "tanggal_arsip" => $this->request->getPost('tanggal_arsip'),
                "keterangan" => $this->request->getPost('keterangan'),
                "id_disposisi" => $this->request->getPost('id_disposisi'),
            ];
            $model->update($id, $data);
            return redirect()->to('arsip_surat')->with('success', "Data Arsip Surat Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new ArsipSuratModel();
        $model->delete($id);
        return redirect()->to('arsip_surat')->with('success', "Data Arsip Surat Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $model = new \App\Models\ArsipSuratModel();

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

$query = $model
            ->select('
                arsip_surat.*,
                surat_masuk.nomor_surat,
                surat_masuk.pengirim,
                surat_masuk.file_surat,
                surat_masuk.qr_code,
                penginputan_disposisi_surat.ditujukan_ke,
                penginputan_disposisi_surat.tanggal_disposisi,
                penginputan_disposisi_surat.instruksi
            ')
            ->join(
                'surat_masuk',
                'surat_masuk.id_surat = arsip_surat.id_surat'
            )
            ->join(
                'penginputan_disposisi_surat',
                'penginputan_disposisi_surat.id_disposisi = arsip_surat.id_disposisi',
                'left'
            );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'arsip_surat.id_arsip'
            );
        }

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'arsip_surat.tanggal_arsip >=',
                    $tanggal_awal
                )
                ->where(
                    'arsip_surat.tanggal_arsip <=',
                    $tanggal_akhir
                );
        }

        $data['arsip_surat'] = $query
        ->orderBy(
            'arsip_surat.id_arsip',
            'ASC'
        )
        ->findAll();
        
        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Arsip Surat');
        $pdf->Image(FCPATH . 'assets/home/kalsel.png', 1, 0.9, 1.8); 
        $pdf->SetFont('Arial','', 14);
        $pdf->Cell(19,0.5,'PEMERINTAH PROVINSI KALIMANTAN SELATAN', 0, 1, 'C');
        $pdf->SetFont('Arial','B', 14);
        $pdf->Cell(19,0.5,'DINAS PEMBERDAYAAN PEREMPUAN, PERLINDUNGAN ANAK', 0, 1, 'C');
        $pdf->Cell(19,0.5,'DAN KELUARGA BERENCANA', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(19, 0.3, 'Jalan Dharma Praja Kawasan Perkantoran Pemerintah Provinsi Kalimantan Selatan', 0, 1, 'C');
        $pdf->Cell(19, 0.3, 'Banjarbaru, Kalimantan Selatan', 0, 1, 'C');
        $pdf->Cell(19, 0.3, 'Telepon/Faksimile (0511)6749310, Posel dinaspppakb.kalsel@gmail.com', 0, 1, 'C');
        $pdf->SetLineWidth(0.1);
        $pdf->Line(1, 3.7, 20, 3.7);
        $pdf->SetLineWidth(0.025);
        $pdf->Line(1, 3.82, 20, 3.82);
        $pdf->ln(1);
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(19, 1, 'Laporan Data Arsip Surat', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Nomor Surat', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Pengirim', 1, 0, 'C');
        $pdf->Cell(3, 1, 'File Surat', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Arsip', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Keterangan', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data['arsip_surat'] as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xNS = $pdf->GetX();
            $yNS = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['nomor_surat'], 0, 'C', true);
            $pdf->Rect($xNS, $yNS, 3, $rowHeight);
            $pdf->SetXY($xNS + 3, $yNS);

            $xPM = $pdf->GetX();
            $yPM = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['pengirim'], 0, 'C', true);
            $pdf->Rect($xPM, $yPM, 3, $rowHeight);
            $pdf->SetXY($xPM + 3, $yPM);

            // === Kolom File Surat (QR Code saja) ===
            $xFS = $pdf->GetX();
            $yFS = $pdf->GetY();

            $link = base_url($row['file_surat']); // link lengkap HP/Laptop

            $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_L,
                'scale'      => 5,
            ]);

            $qrName = WRITEPATH . 'uploads/qr_' . time() . '_' . rand(1000,9999) . '.png';

            // generate dan simpan file
            $qrcode = new QRCode($options);
            $qrcode->render($link, $qrName);

            // Kotak sel kolom
            $pdf->Rect($xFS, $yFS, 3, $rowHeight);

            // Tampilkan QR — otomatis di tengah kolom
            $pdf->Image($qrName, $xFS + 0.8, $yFS + 0.2, 1.6, 1.6);

            // Pindah ke kolom berikutnya
            $pdf->SetXY($xFS + 3, $yFS);

            $xDiK = $pdf->GetX();
            $yDiK = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xDiK, $yDiK, 3, $rowHeight);
            $pdf->SetXY($xDiK + 3, $yDiK);

            $xTA = $pdf->GetX();
            $yTA = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_arsip'])), 0, 'C', true);
            $pdf->Rect($xTA, $yTA, 3, $rowHeight);
            $pdf->SetXY($xTA + 3, $yTA);

            $xKT = $pdf->GetX();
            $yKT = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['keterangan'], 0, 'C', true);
            $pdf->Rect($xKT, $yKT, 3, $rowHeight);
            $pdf->SetXY($xKT + 3, $yKT);

            // === Baris Baru ===
            $pdf->SetY($yStart + $rowHeight);
        }
        $pdf->Ln(2);
        $pdf->Cell(17.3, 0.5, 'Banjarbaru, '.date("d M Y"), 0, 1, "R");
        $pdf->Cell(16.2, 0.5, 'Mengetahui', 0, 1, 'R');
        $pdf->Cell(16.3, 0.5, 'Kepala Dinas', 0, 1, 'R');
        $pdf->Ln(1);
        $pdf->Image(
            FCPATH.'assets/barcode/kepala_dinas.jpg',
            13, // posisi X
            $pdf->GetY(),
            5,  // lebar
            2   // tinggi
        );
        $pdf->Ln(1);
        $pdf->output();

        // bersihin buffer biar PDF gak korup
        if (ob_get_length()) {
            ob_end_clean();
        }

        // header biar browser ngerti ini PDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="laporan_arsip_surat.pdf"');

        $pdf->Output('I', 'laporan_arsip_surat.pdf');
        exit;
    }
}
