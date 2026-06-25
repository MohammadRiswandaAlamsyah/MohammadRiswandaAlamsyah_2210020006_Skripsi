<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KegiatanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Kegiatan extends BaseController
{
    public function index()
    {
        $model = new KegiatanModel();
        $data['kegiatan'] = $model->findAll();
        return view("kegiatan/tampil", $data);
    }

    public function create()
    {
        return view('kegiatan/tambah');
    }

    public function store(){
        $model = new KegiatanModel();
            $data = [
                "nama_kegiatan" => $this->request->getPost('nama_kegiatan'),
                "tanggal" => $this->request->getPost('tanggal'),
                "keterangan" => $this->request->getPost('keterangan')
            ];
            $model->save($data);
            return redirect()->to('kegiatan')->with('success', "Data Kegiatan Berhasil Ditambahkan!");
    }

    public function edit($id){
        $model = new KegiatanModel();
        $data['kegiatan'] = $model->find($id);
        return view("kegiatan/edit", $data);
    }

    public function update($id){
        $model = new KegiatanModel();
            $data = [
                "nama_kegiatan" => $this->request->getPost('nama_kegiatan'),
                "tanggal" => $this->request->getPost('tanggal'),
                "keterangan" => $this->request->getPost('keterangan')
            ];
            $model->update($id, $data);
            return redirect()->to('kegiatan')->with('success', "Data Kegiatan Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new KegiatanModel();
        $model->delete($id);
        return redirect()->to('kegiatan')->with('success', "Data Kegiatan Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\KegiatanModel();
        $data = $model->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Kegiatan');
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
        $pdf->Cell(19, 1, 'Laporan Data Kegiatan', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',11);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(6, 1, 'Nama Kegiatan', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(9, 1, 'Keterangan', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            // === Kolom Nama Kegiatan ===
            $xNama = $pdf->GetX();
            $yNama = $pdf->GetY();
            $pdf->MultiCell(6, 0.5, $row['nama_kegiatan'], 0, 'C', true);
            $pdf->Rect($xNama, $yNama, 6, $rowHeight);
            $pdf->SetXY($xNama + 6, $yNama);

            // === Kolom Tanggal ===
            $xTanggal = $pdf->GetX();
            $yTanggal = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['tanggal'], 0, 'C', true);
            $pdf->Rect($xTanggal, $yTanggal, 3, $rowHeight);
            $pdf->SetXY($xTanggal + 3, $yTanggal);

            // === Kolom Keterangan ===
            $xKet = $pdf->GetX();
            $yKet = $pdf->GetY();
            $pdf->MultiCell(9, 0.5, $row['keterangan'], 0, 'C', true);
            $pdf->Rect($xKet, $yKet, 9, $rowHeight);
            $pdf->SetXY($xKet + 9, $yKet);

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
        header('Content-Disposition: inline; filename="laporan_kegiatan.pdf"');

        $pdf->Output('I', 'laporan_kegiatan.pdf');
        exit;
    }
}
