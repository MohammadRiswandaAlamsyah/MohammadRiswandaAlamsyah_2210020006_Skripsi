<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RKPModel;
use CodeIgniter\HTTP\ResponseInterface;

class RKP extends BaseController
{
    public function index()
    {
        $model = new RKPModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                rkp.*, 
                penginputan_disposisi_surat.ditujukan_ke, 
                penginputan_disposisi_surat.instruksi, 
                penginputan_disposisi_surat.tanggal_disposisi, 
                monitoring_hasil_disposisi_surat.waktu_penyelesaian
            ')
            ->join(
                'monitoring_hasil_disposisi_surat', 
                'monitoring_hasil_disposisi_surat.id_monitoring = rkp.id_monitoring'
            )
            ->join(
                'penginputan_disposisi_surat', 
                'penginputan_disposisi_surat.id_disposisi = rkp.id_disposisi', 
                'left'
            );

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'penginputan_disposisi_surat.tanggal_disposisi >=',
                    $tanggal_awal
                )
                ->where(
                    'penginputan_disposisi_surat.tanggal_disposisi <=',
                    $tanggal_akhir
                );
        }

        $data['rkp'] = $query
        ->orderBy(
            'rkp.id_rkp',
            'ASC'
        )
        ->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        
        return view("rkp/tampil", $data);
    }

    public function create()
    {
        $monitoring_hasil_disposisi_suratModel = new \App\Models\MonitoringHasilDisposisiSuratModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['monitoring_hasil_disposisi_surat'] = $monitoring_hasil_disposisi_suratModel
        ->select('
            monitoring_hasil_disposisi_surat.*,
            penginputan_disposisi_surat.ditujukan_ke,
            penginputan_disposisi_surat.instruksi,
            penginputan_disposisi_surat.tanggal_disposisi
        ')
        ->join(
            'penginputan_disposisi_surat',
            'penginputan_disposisi_surat.id_disposisi = monitoring_hasil_disposisi_surat.id_disposisi'
        )
        ->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view('rkp/tambah', $data);
        
    }

    public function store()
    {
        $model = new RKPModel();
            $data = [
                "id_monitoring" => $this->request->getPost('id_monitoring'),
                "catatan" => $this->request->getPost('catatan'),
                "id_disposisi" => $this->request->getPost('id_disposisi')
            ];
        $model->save($data);
        return redirect()->to('rkp')->with('success', "Data Ringkasan Kinerja Pengelolaan Surat Berhasil Ditambahkan!");
    }

    public function edit($id){
        $rkpModel = new \App\Models\RKPModel();
        $monitoring_hasil_disposisi_suratModel = new \App\Models\MonitoringHasilDisposisiSuratModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['rkp'] = $rkpModel->find($id);
        $data['monitoring_hasil_disposisi_surat'] = $monitoring_hasil_disposisi_suratModel->findAll();
        $data['monitoring_hasil_disposisi_surat'] = $monitoring_hasil_disposisi_suratModel
        ->select('
            monitoring_hasil_disposisi_surat.*,
            penginputan_disposisi_surat.ditujukan_ke,
            penginputan_disposisi_surat.instruksi,
            penginputan_disposisi_surat.tanggal_disposisi
        ')
        ->join(
            'penginputan_disposisi_surat',
            'penginputan_disposisi_surat.id_disposisi = monitoring_hasil_disposisi_surat.id_disposisi'
        )
        ->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view("rkp/edit", $data);
    }

    public function update($id){
        $model = new RKPModel();
            $data = [
                "id_monitoring" => $this->request->getPost('id_monitoring'),
                "catatan" => $this->request->getPost('catatan'),
                "id_disposisi" => $this->request->getPost('id_disposisi')
            ];
            $model->update($id, $data);
            return redirect()->to('rkp')->with('success', "Data Ringkasan Kinerja Pengelolaan Surat Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new RKPModel();
        $model->delete($id);
        return redirect()->to('rkp')->with('success', "Data Ringkasan Kinerja Pengelolaan Surat Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new RKPModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                rkp.*, 
                penginputan_disposisi_surat.ditujukan_ke, 
                penginputan_disposisi_surat.instruksi, 
                penginputan_disposisi_surat.tanggal_disposisi, 
                monitoring_hasil_disposisi_surat.waktu_penyelesaian
            ')
            ->join(
                'monitoring_hasil_disposisi_surat', 
                'monitoring_hasil_disposisi_surat.id_monitoring = rkp.id_monitoring'
            )
            ->join(
                'penginputan_disposisi_surat', 
                'penginputan_disposisi_surat.id_disposisi = rkp.id_disposisi', 
                'left'
            );

        if ($tanggal_awal && $tanggal_akhir) {

            $query
                ->where(
                    'penginputan_disposisi_surat.tanggal_disposisi >=',
                    $tanggal_awal
                )
                ->where(
                    'penginputan_disposisi_surat.tanggal_disposisi <=',
                    $tanggal_akhir
                );
        }

        $data['rkp'] = $query
        ->orderBy(
            'rkp.id_rkp',
            'ASC'
        )
        ->findAll();


        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Ringkasan Kinerja Pengelolaan Surat');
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
        $pdf->Cell(19, 1, 'Laporan Data Ringkasan Kinerja Pengelolaan Surat', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Isi Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Waktu Penyelesaian', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Catatan', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data['rkp'] as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xDiK = $pdf->GetX();
            $yDiK = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xDiK, $yDiK, 3, $rowHeight);
            $pdf->SetXY($xDiK + 3, $yDiK);

            $xIn = $pdf->GetX();
            $yIn = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['instruksi'], 0, 'C', true);
            $pdf->Rect($xIn, $yIn, 4, $rowHeight);
            $pdf->SetXY($xIn + 4, $yIn);

            $xTgDp = $pdf->GetX();
            $yTgDp = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_disposisi'])), 0, 'C', true);
            $pdf->Rect($xTgDp, $yTgDp, 3, $rowHeight);
            $pdf->SetXY($xTgDp + 3, $yTgDp);

            $xWP = $pdf->GetX();
            $yWP = $pdf->GetY();
            $pdf->MultiCell(
                3,
                0.5,
                $row['waktu_penyelesaian'] . ' Hari',
                0,
                'C',
                true
            );
            $pdf->Rect($xWP, $yWP, 3, $rowHeight);
            $pdf->SetXY($xWP + 3, $yWP);

            $xCan = $pdf->GetX();
            $yCan = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['catatan'], 0, 'C', true);
            $pdf->Rect($xCan, $yCan, 5, $rowHeight);
            $pdf->SetXY($xCan + 5, $yCan);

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
        header('Content-Disposition: inline; filename="laporan_rkp.pdf"');

        $pdf->Output('I', 'laporan_rkp.pdf');
        exit;
    }
}
