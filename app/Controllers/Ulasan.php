<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UlasanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Ulasan extends BaseController
{
    public function index()
    {
        $model = new UlasanModel();
        $data['ulasan'] = $model
            ->select('ulasan.*, dokumentasi.kode_kegiatan, dokumentasi.foto_video')
            ->join('dokumentasi', 'dokumentasi.id = ulasan.dokumentasi_id')
            ->findAll();

        return view("ulasan/tampil", $data);
    }

    public function create()
    {
        $dokumentasiModel = new \App\Models\DokumentasiModel();

        $data['dokumentasi'] = $dokumentasiModel->findAll();

        return view('ulasan/tambah', $data);
    }

    public function store()
    {
        $model = new UlasanModel();
        $data = [
            "isi_ulasan"      => $this->request->getPost('isi_ulasan'),
            "kesimpulan"         => $this->request->getPost('kesimpulan'),
            "dokumentasi_id" => $this->request->getPost('dokumentasi_id')
        ];
        $model->save($data);
        return redirect()->to('ulasan')->with('success', "Data Ulasan Berhasil Ditambahkan!");
    }

    public function edit($id)
    {
        $ulasanModel = new \App\Models\UlasanModel();
        $dokumentasiModel = new \App\Models\DokumentasiModel();

        $data['ulasan'] = $ulasanModel->find($id);
        $data['dokumentasi'] = $dokumentasiModel->findAll();

        return view("ulasan/edit", $data);
    }


    public function update($id)
    {
        $model = new UlasanModel();
        $data = [
            "isi_ulasan"      => $this->request->getPost('isi_ulasan'),
            "kesimpulan"         => $this->request->getPost('kesimpulan'),
            "dokumentasi_id" => $this->request->getPost('dokumentasi_id')
        ];
        $model->update($id, $data);
        return redirect()->to('ulasan')->with('success', "Data Ulasan Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new UlasanModel();
        $model->delete($id);
        return redirect()->to('ulasan')->with('success', "Data Ulasan Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\UlasanModel();
        $data = $model
        ->select('ulasan.*, dokumentasi.kode_kegiatan, dokumentasi.foto_video')
        ->join('dokumentasi', 'dokumentasi.id = ulasan.dokumentasi_id', 'left')
        ->orderBy('ulasan.id', 'ASC')
        ->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Ulasan');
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
        $pdf->Cell(19, 1, 'Laporan Data Ulasan', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1, 1, 'No', 1, 0, 'C');
        $pdf->Cell(5.5, 1, 'Isi Ulasan', 1, 0, 'C');
        $pdf->Cell(5.5, 1, 'Kesimpulan', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Kode Kegiatan', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Foto & Video', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $xStart = $pdf->GetX();
            $yStart = $pdf->GetY();

            // === 1. Hitung tinggi baris berdasarkan teks terbanyak ===
            $colsToCheck = [
                
                ['field' => 'isi_ulasan', 'width' => 5.5],
                ['field' => 'kesimpulan', 'width' => 5.5]
            ];

            $maxLines = 0;
            foreach ($colsToCheck as $col) {
                $nb = $pdf->GetStringWidth($row[$col['field']]) / ($col['width'] * 5);
                $nb = ceil($nb);
                if ($nb > $maxLines) $maxLines = $nb;
            }

            $rowHeight = 2; // minimal 2 cm

            // === 2. Gambar semua kolom pakai tinggi $rowHeight ===

            // Kolom No
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);

            // Kolom Isi Ulasan
            $xIsi = $pdf->GetX();
            $yIsi = $pdf->GetY();
            $pdf->MultiCell(5.5, 0.5, $row['isi_ulasan'], 0, 'C', true);
            $pdf->Rect($xIsi, $yIsi, 5.5, $rowHeight);
            $pdf->SetXY($xIsi + 5.5, $yIsi);

            // Kolom Kesimpulan
            $xKes = $pdf->GetX();
            $yKes = $pdf->GetY();
            $pdf->MultiCell(5.5, 0.5, $row['kesimpulan'], 0, 'C', true);
            $pdf->Rect($xKes, $yKes, 5.5, $rowHeight);
            $pdf->SetXY($xKes + 5.5, $yKes);

            // === Kolom Kode Kegiatan ===
            $xKode = $pdf->GetX();
            $yKode = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['kode_kegiatan'], 0, 'C', true);
            $pdf->Rect($xKode, $yKode, 3, $rowHeight);
            $pdf->SetXY($xKode + 3, $yKode);

            // === Kolom Foto Video ===
            $xFoto = $pdf->GetX();
            $yFoto = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['foto_video'], 0, 'C', true);
            $pdf->Rect($xFoto, $yFoto, 3, $rowHeight);
            $pdf->SetXY($xFoto + 3, $yFoto);
            
            // === Akhiri baris ===
            $pdf->SetY($yStart + $rowHeight);
        }
        $pdf->Ln(2);
        $pdf->SetFont('Arial', '', 11);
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
