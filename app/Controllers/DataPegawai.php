<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DataPegawaiModel;
use CodeIgniter\HTTP\ResponseInterface;

class DataPegawai extends BaseController
{
    public function index()
    {
        $model = new DataPegawaiModel();
        $data['data_pegawai'] = $model->findAll();
        return view("data_pegawai/tampil", $data);
    }

    public function create()
    {
        return view('data_pegawai/tambah');
    }

    public function store()
    {
        $model = new DataPegawaiModel();
            $data = [
                "nip" => $this->request->getPost('nip'),
                "nama" => $this->request->getPost('nama'),
                "jabatan" => $this->request->getPost('jabatan'),
                "bidang" => $this->request->getPost('bidang')
            ];
        $model->save($data);
        return redirect()->to('data_pegawai')->with('success', "Data Pegawai Berhasil Ditambahkan!");
    }

    public function edit($id){
        $model = new DataPegawaiModel();
        $data['data_pegawai'] = $model->find($id);
        return view("data_pegawai/edit", $data);
    }

    public function update($id){
        $model = new DataPegawaiModel();
            $data = [
                "nip" => $this->request->getPost('nip'),
                "nama" => $this->request->getPost('nama'),
                "jabatan" => $this->request->getPost('jabatan'),
                "bidang" => $this->request->getPost('bidang')
            ];
            $model->update($id, $data);
            return redirect()->to('data_pegawai')->with('success', "Data Pegawai Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new DataPegawaiModel();
        $model->delete($id);
        return redirect()->to('data_pegawai')->with('success', "Data Pegawai Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\DataPegawaiModel();
        $data = $model->findAll();

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Pegawai');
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
        $pdf->Cell(19, 1, 'Laporan Data Pegawai', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',11);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'NIP', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Nama', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Jabatan', 1, 0, 'C');
        $pdf->Cell(5, 1, 'Bidang', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            // === Kolom NIP ===
            $xNp = $pdf->GetX();
            $yNp = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['nip'], 0, 'C', true);
            $pdf->Rect($xNp, $yNp, 3, $rowHeight);
            $pdf->SetXY($xNp + 3, $yNp);

            // === Kolom Nama ===
            $xNm = $pdf->GetX();
            $yNm = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['nama'], 0, 'C', true);
            $pdf->Rect($xNm, $yNm, 5, $rowHeight);
            $pdf->SetXY($xNm + 5, $yNm);

            // === Kolom Jabatan ===
            $xJb = $pdf->GetX();
            $yJb = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['jabatan'], 0, 'C', true);
            $pdf->Rect($xJb, $yJb, 5, $rowHeight);
            $pdf->SetXY($xJb + 5, $yJb);

            // === Kolom Bidang ===
            $xBd = $pdf->GetX();
            $yBd = $pdf->GetY();
            $pdf->MultiCell(5, 0.5, $row['bidang'], 0, 'C', true);
            $pdf->Rect($xBd, $yBd, 5, $rowHeight);
            $pdf->SetXY($xBd + 5, $yBd);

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
