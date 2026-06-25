<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenyampaianHasilDisposisiSuratModel;
use CodeIgniter\HTTP\ResponseInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PenyampaianHasilDisposisiSurat extends BaseController
{
    public function index()
    {
        $model = new PenyampaianHasilDisposisiSuratModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                penyampaian_hasil_disposisi_surat.*,
                penginputan_disposisi_surat.tanggal_disposisi,
                penginputan_disposisi_surat.instruksi,
                penginputan_disposisi_surat.ditujukan_ke
            ')
            ->join(
                'penginputan_disposisi_surat',
                'penginputan_disposisi_surat.id_disposisi = penyampaian_hasil_disposisi_surat.id_disposisi'
            );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'penyampaian_hasil_disposisi_surat.id_hasil'
            );
        }

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'penyampaian_hasil_disposisi_surat.tanggal_selesai >=',
                    $tanggal_awal
                )
                ->where(
                    'penyampaian_hasil_disposisi_surat.tanggal_selesai <=',
                    $tanggal_akhir
                );
        }

        $data['penyampaian_hasil_disposisi_surat'] = $query
        ->orderBy(
            'penyampaian_hasil_disposisi_surat.id_hasil',
            'ASC'
        )
        ->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        return view("penyampaian_hasil_disposisi_surat/tampil", $data);
    }

    public function create()
    {
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view('penyampaian_hasil_disposisi_surat/tambah', $data);
    }

    public function store()
    {
        $model = new \App\Models\PenyampaianHasilDisposisiSuratModel();
            $model->save([
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "tanggal_selesai" => $this->request->getPost('tanggal_selesai'),
                "diterima" => $this->request->getPost('diterima')
            ]);

        $penginputanModel = new \App\Models\PenginputanDisposisiSuratModel();

        $disposisi = $penginputanModel->find(
            $this->request->getPost('id_disposisi')
        );

        $id_surat = $disposisi['id_surat'];

        $suratModel = new \App\Models\SuratMasukModel();

        $suratModel->update(
            $id_surat,
            [
                'tracking_status' => 'PENYAMPAIAN HASIL DISPOSISI SURAT'
            ]
        );

        return redirect()->to('penyampaian_hasil_disposisi_surat')
            ->with('success', 'Data Penyampaian Hasil Disposisi Surat berhasil ditambahkan!');
    }

    public function edit($id){
        $penyampaian_hasil_disposisi_suratModel = new \App\Models\PenyampaianHasilDisposisiSuratModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['penyampaian_hasil_disposisi_surat'] = $penyampaian_hasil_disposisi_suratModel->find($id);
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->find();
        return view("penyampaian_hasil_disposisi_surat/edit", $data);
    }

    public function update($id){
        $model = new PenyampaianHasilDisposisiSuratModel();
            $data = [
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "tanggal_selesai" => $this->request->getPost('tanggal_selesai'),
                "diterima" => $this->request->getPost('diterima')
            ];
            $model->update($id, $data);
            return redirect()->to('penyampaian_hasil_disposisi_surat')->with('success', "Data Penynampaian Hasil Disposisi Surat Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new PenyampaianHasilDisposisiSuratModel();
        $model->delete($id);
        return redirect()->to('penyampaian_hasil_disposisi_surat')->with('success', "Data Penyampaian Hasil Disposisi Surat Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $model = new \App\Models\PenyampaianHasilDisposisiSuratModel();

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
        ->select('
            penyampaian_hasil_disposisi_surat.*,
            penginputan_disposisi_surat.tanggal_disposisi,
            penginputan_disposisi_surat.instruksi,
            penginputan_disposisi_surat.ditujukan_ke
        ')
        ->join(
            'penginputan_disposisi_surat',
            'penginputan_disposisi_surat.id_disposisi = penyampaian_hasil_disposisi_surat.id_disposisi'
        );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'penyampaian_hasil_disposisi_surat.id_hasil'
            );
        }

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'penginputan_disposisi_surat.tanggal_selesai >=',
                    $tanggal_awal
                )
                ->where(
                    'penginputan_disposisi_surat.tanggal_selesai <=',
                    $tanggal_akhir
                );
        }

        $data = $query
        ->orderBy(
            'penyampaian_hasil_disposisi_surat.id_hasil',
            'ASC'
        )
        ->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Penyampaian Hasil Disposisi Surat');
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
        $pdf->Cell(19, 1, 'Laporan Data Penyampaian Hasil Disposisi Surat', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Disposisi', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Isi Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Penyampaian', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Diterima', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);

            $xTD = $pdf->GetX();
            $yTD = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_disposisi'])), 0, 'C', true);
            $pdf->Rect($xTD, $yTD, 3, $rowHeight);
            $pdf->SetXY($xTD + 3, $yTD);

            $xDiK = $pdf->GetX();
            $yDiK = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xDiK, $yDiK, 4, $rowHeight);
            $pdf->SetXY($xDiK + 4, $yDiK);

            $xID = $pdf->GetX();
            $yID = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['instruksi'], 0, 'C', true);
            $pdf->Rect($xID, $yID, 4, $rowHeight);
            $pdf->SetXY($xID + 4, $yID);

            $xTS = $pdf->GetX();
            $yTS = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_selesai'])), 0, 'C', true);
            $pdf->Rect($xTS, $yTS, 3, $rowHeight);
            $pdf->SetXY($xTS + 3, $yTS);

            $xDm = $pdf->GetX();
            $yDm = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['diterima'], 0, 'C', true);
            $pdf->Rect($xDm, $yDm, 4, $rowHeight);
            $pdf->SetXY($xDm + 4, $yDm);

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
        header('Content-Disposition: inline; filename="laporan_penyampaian_hasil_disposisi_surat.pdf"');

        $pdf->Output('I', 'laporan_penyampaian_hasil_disposisi_surat.pdf');
        exit;
    }
}
