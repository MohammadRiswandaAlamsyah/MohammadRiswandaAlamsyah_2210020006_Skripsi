<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MonitoringHasilDisposisiSuratModel;
use CodeIgniter\HTTP\ResponseInterface;

class MonitoringHasilDisposisiSurat extends BaseController
{
    public function index()
    {
        $model = new MonitoringHasilDisposisiSuratModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                monitoring_hasil_disposisi_surat.*,
                penginputan_disposisi_surat.ditujukan_ke, penginputan_disposisi_surat.instruksi,
                penginputan_disposisi_surat.tanggal_disposisi,
                arsip_surat.tanggal_arsip,
                DATEDIFF(arsip_surat.tanggal_arsip, penginputan_disposisi_surat.tanggal_disposisi) AS waktu_penyelesaian
            ')
            ->join(
                'arsip_surat', 
                'arsip_surat.id_arsip = monitoring_hasil_disposisi_surat.id_arsip'
            )
            ->join(
                'penginputan_disposisi_surat', 
                'penginputan_disposisi_surat.id_disposisi = monitoring_hasil_disposisi_surat.id_disposisi'
            );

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

        $data['monitoring_hasil_disposisi_surat'] = $query
        ->orderBy(
            'monitoring_hasil_disposisi_surat.id_monitoring',
            'ASC'
        )
        ->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        return view("monitoring_hasil_disposisi_surat/tampil", $data);
    }

    public function create()
    {
        $arsip_suratModel = new \App\Models\ArsipSuratModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['arsip_surat'] = $arsip_suratModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view('monitoring_hasil_disposisi_surat/tambah', $data);
    }

    public function store()
    {
        $model = new MonitoringHasilDisposisiSuratModel();
        
        $id_disposisi = $this->request->getPost('id_disposisi');
        $id_arsip = $this->request->getPost('id_arsip');

        $disposisiModel = new \App\Models\PenginputanDisposisiSuratModel();
        $arsipModel = new \App\Models\ArsipSuratModel();

        $disposisi = $disposisiModel->find($id_disposisi);
        $arsip = $arsipModel->find($id_arsip);

        $tglDisposisi = new \DateTime($disposisi['tanggal_disposisi']);
        $tglArsip = new \DateTime($arsip['tanggal_arsip']);

        $selisih = $tglDisposisi->diff($tglArsip)->days;

        $data = [
            'id_disposisi' => $id_disposisi,
            'id_arsip' => $id_arsip,
            'waktu_penyelesaian' => $selisih
        ];
        $model->save($data);
        return redirect()->to('monitoring_hasil_disposisi_surat')->with('success', "Data Monitoring Hasil Disposisi Surat Berhasil Ditambahkan!");

    }

    public function edit($id){
        $monitoring_hasil_disposisi_suratModel = new \App\Models\MonitoringHasilDisposisiSuratModel();
        $arsip_suratModel = new \App\Models\ArsipSuratModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['monitoring_hasil_disposisi_surat'] = $monitoring_hasil_disposisi_suratModel->find($id);
        $data['arsip_surat'] = $arsip_suratModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view("monitoring_hasil_disposisi_surat/edit", $data);
    }

    public function update($id){
        $model = new MonitoringHasilDisposisiSuratModel();
$id_disposisi = $this->request->getPost('id_disposisi');
        $id_arsip = $this->request->getPost('id_arsip');

        $disposisiModel = new \App\Models\PenginputanDisposisiSuratModel();
        $arsipModel = new \App\Models\ArsipSuratModel();

        $disposisi = $disposisiModel->find($id_disposisi);
        $arsip = $arsipModel->find($id_arsip);

        $tglDisposisi = new \DateTime($disposisi['tanggal_disposisi']);
        $tglArsip = new \DateTime($arsip['tanggal_arsip']);

        $selisih = $tglDisposisi->diff($tglArsip)->days;

        $data = [
            'id_disposisi' => $id_disposisi,
            'id_arsip' => $id_arsip,
            'waktu_penyelesaian' => $selisih
        ];
            $model->update($id, $data);
            return redirect()->to('monitoring_hasil_disposisi_surat')->with('success', "Data Monitoring Hasil Disposisi Surat Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new MonitoringHasilDisposisiSuratModel();
        $model->delete($id);
        return redirect()->to('monitoring_hasil_disposisi_surat')->with('success', "Data Monitoring Hasil Disposisi Surat Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new MonitoringHasilDisposisiSuratModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                monitoring_hasil_disposisi_surat.*,
                penginputan_disposisi_surat.ditujukan_ke, penginputan_disposisi_surat.instruksi,
                penginputan_disposisi_surat.tanggal_disposisi,
                arsip_surat.tanggal_arsip,
                DATEDIFF(arsip_surat.tanggal_arsip, penginputan_disposisi_surat.tanggal_disposisi) AS waktu_penyelesaian
            ')
            ->join(
                'arsip_surat', 
                'arsip_surat.id_arsip = monitoring_hasil_disposisi_surat.id_arsip'
            )
            ->join(
                'penginputan_disposisi_surat', 
                'penginputan_disposisi_surat.id_disposisi = monitoring_hasil_disposisi_surat.id_disposisi'
            );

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

        $data['monitoring_hasil_disposisi_surat'] = $query
        ->orderBy(
            'monitoring_hasil_disposisi_surat.id_monitoring',
            'ASC'
        )
        ->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Monitoring Hasil Disposisi Surat');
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
        $pdf->Cell(19, 1, 'Laporan Data Monitoring Hasil Disposisi Surat', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Isi Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal Arsip', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Waktu Penyelesaian', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data['monitoring_hasil_disposisi_surat'] as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xDiK = $pdf->GetX();
            $yDiK = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xDiK, $yDiK, 4, $rowHeight);
            $pdf->SetXY($xDiK + 4, $yDiK);

            $xIn = $pdf->GetX();
            $yIn = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['instruksi'], 0, 'C', true);
            $pdf->Rect($xIn, $yIn, 5, $rowHeight);
            $pdf->SetXY($xIn + 5, $yIn);

            $xTgDi = $pdf->GetX();
            $yTgDi = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_disposisi'])), 0, 'C', true);
            $pdf->Rect($xTgDi, $yTgDi, 3, $rowHeight);
            $pdf->SetXY($xTgDi + 3, $yTgDi);

            $xTgAr = $pdf->GetX();
            $yTgAr = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, date('d-m-Y', strtotime($row['tanggal_arsip'])), 0, 'C', true);
            $pdf->Rect($xTgAr, $yTgAr, 3, $rowHeight);
            $pdf->SetXY($xTgAr + 3, $yTgAr);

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
        header('Content-Disposition: inline; filename="laporan_monitoring_hasil_disposisi_surat.pdf"');

        $pdf->Output('I', 'laporan_monitoring_hasil_disposisi_surat.pdf');
        exit;
    }
}
