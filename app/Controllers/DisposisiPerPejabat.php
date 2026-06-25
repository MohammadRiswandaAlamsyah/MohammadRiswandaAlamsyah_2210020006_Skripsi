<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DisposisiPerPejabatModel;
use CodeIgniter\HTTP\ResponseInterface;

class DisposisiPerPejabat extends BaseController
{
    public function index()
    {
        $model = new DisposisiPerPejabatModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                disposisi_per_pejabat.*,
                penginputan_disposisi_surat.ditujukan_ke,
                penginputan_disposisi_surat.instruksi,
                arsip_surat.tanggal_arsip
            ')
            ->join(
                'penginputan_disposisi_surat',
                'penginputan_disposisi_surat.id_disposisi = disposisi_per_pejabat.id_disposisi'
            )
            ->join(
                'arsip_surat',
                'arsip_surat.id_arsip = disposisi_per_pejabat.id_arsip_surat',
                'left'
            );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'disposisi_per_pejabat.id_riwayat'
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

        $data['disposisi_per_pejabat'] = $query
        ->orderBy(
            'disposisi_per_pejabat.id_riwayat',
            'ASC'
        )
        ->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        

        return view("disposisi_per_pejabat/tampil", $data);
    }

    public function create()
    {
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $arsip_suratModel = new \App\Models\ArsipSuratModel();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        $data['arsip_surat'] = $arsip_suratModel->findAll();
        return view('disposisi_per_pejabat/tambah', $data);
    }

    public function store()
    {
        $model = new DisposisiPerPejabatModel();
        $idArsip = $this->request->getPost('id_arsip_surat');
        if ($idArsip === '' || $idArsip === null) {
            $idArsip = null;
        }
            $data = [
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "id_arsip_surat"  => $idArsip,
                "status" => $this->request->getPost('status')
            ];
        $model->save($data);
        return redirect()->to('disposisi_per_pejabat')->with('success', "Data Disposisi Per Pejabat Berhasil Ditambahkan!");
    }

    public function edit($id){
        $disposisi_per_pejabatModel = new \App\Models\DisposisiPerPejabatModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $arsip_suratModel = new \App\Models\ArsipSuratModel();
        $data['disposisi_per_pejabat'] = $disposisi_per_pejabatModel->find($id);
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        $data['arsip_surat'] = $arsip_suratModel->findAll();
        return view("disposisi_per_pejabat/edit", $data);
    }

    public function update($id){
        $model = new DisposisiPerPejabatModel();
        $idArsip = $this->request->getPost('id_arsip_surat');
        if ($idArsip === '' || $idArsip === null) {
            $idArsip = null;
        }
            $data = [
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "id_arsip_surat"  => $idArsip,
                "status" => $this->request->getPost('status')
            ];
            $model->update($id, $data);
            return redirect()->to('disposisi_per_pejabat')->with('success', "Data Disposisi Per Pejabat Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new DisposisiPerPejabatModel();
        $model->delete($id);
        return redirect()->to('disposisi_per_pejabat')->with('success', "Data Disposisi Per Pejabat Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        $model = new \App\Models\DisposisiPerPejabatModel();

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model
            ->select('
                disposisi_per_pejabat.*,
                penginputan_disposisi_surat.ditujukan_ke,
                penginputan_disposisi_surat.instruksi,
                arsip_surat.tanggal_arsip
            ')
            ->join(
                'penginputan_disposisi_surat',
                'penginputan_disposisi_surat.id_disposisi = disposisi_per_pejabat.id_disposisi'
            )
            ->join(
                'arsip_surat',
                'arsip_surat.id_arsip = disposisi_per_pejabat.id_arsip_surat',
                'left'
            );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy(
                'disposisi_per_pejabat.id_riwayat'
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

        $data['disposisi_per_pejabat'] = $query
        ->orderBy(
            'disposisi_per_pejabat.id_riwayat',
            'ASC'
        )
        ->findAll();
        

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Disposisi Per Pejabat');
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
        $pdf->Cell(19, 1, 'Laporan Data Disposisi Per Pejabat', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Isi Disposisi', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Tanggal Arsip', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Status', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data['disposisi_per_pejabat'] as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xTD = $pdf->GetX();
            $yTD = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xTD, $yTD, 3, $rowHeight);
            $pdf->SetXY($xTD + 3, $yTD);

            $xID = $pdf->GetX();
            $yID = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['instruksi'], 0, 'C', true);
            $pdf->Rect($xID, $yID, 5, $rowHeight);
            $pdf->SetXY($xID + 5, $yID);

            $xBD = $pdf->GetX();
            $yBD = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, date('d-m-Y', strtotime($row['tanggal_arsip'])), 0, 'C', true);
            $pdf->Rect($xBD, $yBD, 5, $rowHeight);
            $pdf->SetXY($xBD + 5, $yBD);

            $xSP = $pdf->GetX();
            $ySP = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['status'], 0, 'C', true);
            $pdf->Rect($xSP, $ySP, 5, $rowHeight);
            $pdf->SetXY($xSP + 5, $ySP);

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
        header('Content-Disposition: inline; filename="laporan_disposisi_per_pejabat.pdf"');

        $pdf->Output('I', 'laporan_disposisi_per_pejabat.pdf');
        exit;
    }
}
