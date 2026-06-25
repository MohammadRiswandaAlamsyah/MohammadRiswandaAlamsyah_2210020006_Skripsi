<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokumentasiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Dokumentasi extends BaseController
{
    public function index()
    {
        $model = new DokumentasiModel();
        $data['dokumentasi'] = $model->findAll();
        return view("dokumentasi/tampil", $data);
    }

    public function create()
    {
        return view('dokumentasi/tambah');
    }

    public function store()
    {
        $model = new DokumentasiModel();
            $data = [
                "kode_kegiatan" => $this->request->getPost('kode_kegiatan'),
                "foto_video" => $this->request->getPost('foto_video')
            ];
            $model->save($data);
            return redirect()->to('dokumentasi')->with('success', "Data Dokumentasi Berhasil Ditambahkan!");
    }


    public function edit($id){
        $model = new DokumentasiModel();
        $data['dokumentasi'] = $model->find($id);
        return view("dokumentasi/edit", $data);
    }

    public function update($id)
    {
        $model = new DokumentasiModel();
            $data = [
                "kode_kegiatan" => $this->request->getPost('kode_kegiatan'),
                "foto_video" => $this->request->getPost('foto_video')
            ];
            $model->update($id, $data);
            return redirect()->to('dokumentasi')->with('success', "Data Dokumentasi Berhasil Diupdate!");
    }


    public function delete($id){
        $model = new DokumentasiModel();
        $model->delete($id);
        return redirect()->to('dokumentasi')->with('success', "Data Dokumentasi Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\DokumentasiModel();
        $data = $model->findAll();

        $pdf = new \FPDF('P', 'cm', 'A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Dokumentasi');

        // Header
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
        $pdf->Ln(1);

        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(19, 1, 'Laporan Data Dokumentasi', 0, 1, 'C');
        $pdf->Ln();

        // Header tabel
        $pdf->SetFont('Arial','B',11);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(9, 1, 'Kode Kegiatan', 1, 0, 'C');
        $pdf->Cell(9, 1, 'Foto & Video', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            // === Kolom Kode Kegiatan ===
            $xKode = $pdf->GetX();
            $yKode = $pdf->GetY();
            $pdf->MultiCell(9, 0.5, $row['kode_kegiatan'], 0, 'C', true);
            $pdf->Rect($xKode, $yKode, 9, $rowHeight);
            $pdf->SetXY($xKode + 9, $yKode);

            // === Kolom Foto Video ===
            $xFoto = $pdf->GetX();
            $yFoto = $pdf->GetY();
            $pdf->MultiCell(9, 0.5, $row['foto_video'], 0, 'C', true);
            $pdf->Rect($xFoto, $yFoto, 9, $rowHeight);
            $pdf->SetXY($xFoto + 9, $yFoto);

            // === Baris Baru ===
            $pdf->SetY($yStart + $rowHeight);
        }
        // Footer tanda tangan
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

        // Bersihkan buffer
        if (ob_get_length()) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="laporan_dokumentasi.pdf"');

        $pdf->Output('I', 'laporan_dokumentasi.pdf');
        exit;
    }

}
