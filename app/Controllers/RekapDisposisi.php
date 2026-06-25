<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RekapDisposisiModel;
use CodeIgniter\HTTP\ResponseInterface;

class RekapDisposisi extends BaseController
{
    public function index()
    {
        $model = new RekapDisposisiModel();
        $data['rekap_disposisi'] = $model->findAll();
        return view("rekap_disposisi/tampil", $data);
    }

    public function create()
    {
        return view('rekap_disposisi/tambah');
    }

    public function store(){
        $model = new RekapDisposisiModel();
            $data = [
                "bulan" => $this->request->getPost('bulan'),
                "tahun" => $this->request->getPost('tahun'),
                "total_surat" => $this->request->getPost('total_surat'),
                "total_disposisi" => $this->request->getPost('total_disposisi'),
                "total_selesai" => $this->request->getPost('total_selesai')
            ];
            $model->save($data);
            return redirect()->to('rekap_disposisi')->with('success', "Data Rekap Disposisi Berhasil Ditambahkan!");
    }

    public function edit($id){
        $model = new RekapDisposisiModel();
        $data['rekap_disposisi'] = $model->find($id);
        return view("rekap_disposisi/edit", $data);
    }

    public function update($id){
        $model = new RekapDisposisiModel();
            $data = [
                "bulan" => $this->request->getPost('bulan'),
                "tahun" => $this->request->getPost('tahun'),
                "total_surat" => $this->request->getPost('total_surat'),
                "total_disposisi" => $this->request->getPost('total_disposisi'),
                "total_selesai" => $this->request->getPost('total_selesai')
            ];
            $model->update($id, $data);
            return redirect()->to('rekap_disposisi')->with('success', "Data Rekap Disposisi Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new RekapDisposisiModel();
        $model->delete($id);
        return redirect()->to('rekap_disposisi')->with('success', "Data Rekap Disposisi Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\RekapDisposisiModel();
        $data = $model->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Rekap Disposisi');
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
        $pdf->Cell(19, 1, 'Laporan Data Rekap Disposisi', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',11);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Bulan', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tahun', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Total Surat', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Total Disposisi', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Total Selesai', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xBN = $pdf->GetX();
            $yBN = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['bulan'], 0, 'C', true);
            $pdf->Rect($xBN, $yBN, 3, $rowHeight);
            $pdf->SetXY($xBN + 3, $yBN);

            $xTN = $pdf->GetX();
            $yTN = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['tahun'], 0, 'C', true);
            $pdf->Rect($xTN, $yTN, 3, $rowHeight);
            $pdf->SetXY($xTN + 3, $yTN);

            $xTS = $pdf->GetX();
            $yTS = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['total_surat'], 0, 'C', true);
            $pdf->Rect($xTS, $yTS, 4, $rowHeight);
            $pdf->SetXY($xTS + 4, $yTS);
            
            $xTD = $pdf->GetX();
            $yTD = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['total_disposisi'], 0, 'C', true);
            $pdf->Rect($xTD, $yTD, 4, $rowHeight);
            $pdf->SetXY($xTD + 4, $yTD);

            $xTL = $pdf->GetX();
            $yTL = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['total_selesai'], 0, 'C', true);
            $pdf->Rect($xTL, $yTL, 4, $rowHeight);
            $pdf->SetXY($xTL + 4, $yTL);

            // === Baris Baru ===
            $pdf->SetY($yStart + $rowHeight);
        }
        $pdf->Ln(2);
        $pdf->Cell(17.3, 0.5, 'Banjarbaru, '.date("d M Y"), 0, 1, "R");
        $pdf->Cell(16.2, 0.5, 'Mengetahui', 0, 1, 'R');
        $pdf->Cell(16.3, 0.5, 'Kepala Dinas', 0, 1, 'R');
        $pdf->Ln(2);
        $pdf->SetFont('Arial', 'BU', 11);
        $pdf->Cell(17.8, 0.5, 'Husnul Hatimah, S.H., M.H.', 0, 1, 'R');
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(17.85, 0.5, 'NIP. 19670705 166503 2 004', 0, 1, 'R');
        $pdf->SetFont('Arial', '', 11);
        $pdf->output();

        // bersihin buffer biar PDF gak korup
        if (ob_get_length()) {
            ob_end_clean();
        }

        // header biar browser ngerti ini PDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="laporan_rekap_disposisi.pdf"');

        $pdf->Output('I', 'laporan_rekap_disposisi.pdf');
        exit;
    }
}
