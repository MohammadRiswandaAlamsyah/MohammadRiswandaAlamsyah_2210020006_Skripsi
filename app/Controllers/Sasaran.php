<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SasaranModel;
use CodeIgniter\HTTP\ResponseInterface;

class Sasaran extends BaseController
{
    public function index()
    {
        $model = new SasaranModel();
        $data['sasaran'] = $model
            ->select('sasaran.*, kegiatan.nama_kegiatan, kegiatan.tanggal, kegiatan.keterangan')
            ->join('kegiatan', 'kegiatan.id = sasaran.kegiatan_id')
            ->findAll();

        return view("sasaran/tampil", $data);
    }

    public function create()
    {
        $kegiatanModel = new \App\Models\KegiatanModel();

        $data['kegiatan'] = $kegiatanModel->findAll();

        return view('sasaran/tambah', $data);
    }

    public function store()
    {
        $model = new SasaranModel();
        $data = [
            "sasaran_kegiatan"      => $this->request->getPost('sasaran_kegiatan'),
            "capaian_kegiatan"         => $this->request->getPost('capaian_kegiatan'),
            "kegiatan_id"    => $this->request->getPost('kegiatan_id')
        ];
        $model->save($data);
        return redirect()->to('sasaran')->with('success', "Data Sasaran Berhasil Ditambahkan!");
    }

    public function edit($id)
    {
        $sasaranModel = new \App\Models\SasaranModel();
        $kegiatanModel = new \App\Models\KegiatanModel();

        $data['sasaran'] = $sasaranModel->find($id);
        $data['kegiatan'] = $kegiatanModel->findAll();

        return view("sasaran/edit", $data);
    }


    public function update($id)
    {
        $model = new SasaranModel();
        $data = [
            "sasaran_kegiatan"      => $this->request->getPost('sasaran_kegiatan'),
            "capaian_kegiatan"         => $this->request->getPost('capaian_kegiatan'),
            "kegiatan_id"    => $this->request->getPost('kegiatan_id')
        ];
        $model->update($id, $data);
        return redirect()->to('sasaran')->with('success', "Data Sasaran Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new SasaranModel();
        $model->delete($id);
        return redirect()->to('sasaran')->with('success', "Data Sasaran Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\SasaranModel();
        $data = $model
        ->select('sasaran.*, kegiatan.nama_kegiatan, kegiatan.tanggal, kegiatan.keterangan')
        ->join('kegiatan', 'kegiatan.id = sasaran.kegiatan_id')
        ->orderBy('sasaran.id', 'ASC')
        ->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Sasaran');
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
        $pdf->Cell(19, 1, 'Laporan Data Sasaran', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1, 1, 'No', 1, 0, 'C');
        $pdf->Cell(4.5, 1, 'Sasaran Kegiatan', 1, 0, 'C');
        $pdf->Cell(4.5, 1, 'Capaian Kegiatan', 1, 0, 'C');
        $pdf->Cell(2.2, 1, 'Nama Kegiatan', 1, 0, 'C');
        $pdf->Cell(1.8, 1, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Keterangan', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $xStart = $pdf->GetX();
            $yStart = $pdf->GetY();

            // === 1. Hitung tinggi baris berdasarkan teks terbanyak ===
            $colsToCheck = [
                ['field' => 'sasaran_kegiatan', 'width' => 4.5],
                ['field' => 'capaian_kegiatan', 'width' => 4.5],
                ['field' => 'nama_kegiatan', 'width' => 2],
                ['field' => 'tanggal', 'width' => 1],
                ['field' => 'keterangan', 'width' => 5]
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

            // === Kolom Sasaran Kegiatan ===
            $xSa = $pdf->GetX();
            $ySa = $pdf->GetY();
            $pdf->MultiCell(4.5, 0.5, $row['sasaran_kegiatan'], 0, 'C', true);
            $pdf->Rect($xSa, $ySa, 4.5, $rowHeight);
            $pdf->SetXY($xSa + 4.5, $ySa);

            // === Kolom Capaian Kegiatan ===
            $xCa = $pdf->GetX();
            $yCa = $pdf->GetY();
            $pdf->MultiCell(4.5, 0.5, $row['capaian_kegiatan'], 0, 'C', true);
            $pdf->Rect($xCa, $yCa, 4.5, $rowHeight);
            $pdf->SetXY($xCa + 4.5, $yCa);

            // Kolom Nama Kegiatan
            $xNama = $pdf->GetX();
            $yNama = $pdf->GetY();
            $pdf->MultiCell(2.2, 0.5, $row['nama_kegiatan'], 0, 'C', true);
            $pdf->Rect($xNama, $yNama, 2.2, $rowHeight);
            $pdf->SetXY($xNama + 2.2, $yNama);

            // Kolom Tanggal
            $xTanggal = $pdf->GetX();
            $yTanggal = $pdf->GetY();
            $pdf->MultiCell(1.8, 0.5, $row['tanggal'], 0, 'C', true);
            $pdf->Rect($xTanggal, $yTanggal, 1.8, $rowHeight);
            $pdf->SetXY($xTanggal + 1.8, $yTanggal);

            // Kolom Keterangan
            $xKeterangan = $pdf->GetX();
            $yKeterangan = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['keterangan'], 0, 'L', true);
            $pdf->Rect($xKeterangan, $yKeterangan, 5, $rowHeight);
            $pdf->SetXY($xKeterangan + 5, $yKeterangan);
            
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
