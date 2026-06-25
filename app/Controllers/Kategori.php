<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use CodeIgniter\HTTP\ResponseInterface;

class Kategori extends BaseController
{
    public function index()
    {
        $model = new KategoriModel();
        $role = session()->get('role');
        $jabatan = session()->get('jabatan');
        $sifat = $this->request->getGet('sifat');
        // Kepala Dinas dan Admin lihat semua
        $query = $model
        ->select('
            kategori.*,
            surat_masuk.nomor_surat,
            surat_masuk.pengirim,
            penginputan_disposisi_surat.instruksi,
            penginputan_disposisi_surat.ditujukan_ke
        ')
        ->join(
            'surat_masuk',
            'surat_masuk.id_surat = kategori.id_surat'
        )
        ->join(
            'penginputan_disposisi_surat',
            'penginputan_disposisi_surat.id_disposisi = kategori.id_disposisi',
            'left'
        );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy('kategori.id_kategori');
        }
        if (!empty($sifat)) {
            $query->where('kategori.sifat', $sifat);
        }
        $data['kategori'] = $query
            ->orderBy('kategori.id_kategori', 'ASC')
            ->findAll();

        $data['sifat'] = $sifat;
        
        return view("kategori/tampil", $data);
    }

    public function create()
    {
        $surat_masukModel = new \App\Models\SuratMasukModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['surat_masuk'] = $surat_masukModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view('kategori/tambah', $data);
    }

    public function store()
    {
        $model = new KategoriModel();
        $data = [
                "id_surat" => $this->request->getPost('id_surat'),
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "sifat" => $this->request->getPost('sifat'),
                "deskripsi" => $this->request->getPost('deskripsi')
            ];
        $model->save($data);
        return redirect()->to('kategori')->with('success', "Data Kategori Berhasil Ditambahkan!");
    }

    public function edit($id){
        $kategoriModel = new \App\Models\KategoriModel();
        $surat_masukModel = new \App\Models\SuratMasukModel();
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $data['kategori'] = $kategoriModel->find($id);
        $data['surat_masuk'] = $surat_masukModel->findAll();
        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->findAll();
        return view("kategori/edit", $data);
    }

    public function update($id){
        $model = new KategoriModel();
        $data = [
                "id_surat" => $this->request->getPost('id_surat'),
                "id_disposisi" => $this->request->getPost('id_disposisi'),
                "sifat" => $this->request->getPost('sifat'),
                "deskripsi" => $this->request->getPost('deskripsi')
            ];
            $model->update($id, $data);
            return redirect()->to('kategori')->with('success', "Data Kategori Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new KategoriModel();
        $model->delete($id);
        return redirect()->to('kategori')->with('success', "Data Kategori Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';
        $model = new KategoriModel();
        $role = session()->get('role');
        $jabatan = session()->get('jabatan');
        $sifat = $this->request->getGet('sifat');
        $query = $model
        ->select('
            kategori.*,
            surat_masuk.nomor_surat,
            surat_masuk.pengirim,
            penginputan_disposisi_surat.instruksi,
            penginputan_disposisi_surat.ditujukan_ke
        ')
        ->join(
            'surat_masuk',
            'surat_masuk.id_surat = kategori.id_surat'
        )
        ->join(
            'penginputan_disposisi_surat',
            'penginputan_disposisi_surat.id_disposisi = kategori.id_disposisi',
            'left'
        );

        if ($role != 'Pimpinan' && $role != 'Admin') {

            $query->like(
                'penginputan_disposisi_surat.ditujukan_ke',
                $jabatan
            );

            $query->groupBy('kategori.id_kategori');
        }
        if (!empty($sifat)) {
            $query->where('kategori.sifat', $sifat);
        }
        $data = $query
        ->orderBy('kategori.id_kategori', 'ASC')
        ->findAll();
        

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Kategori');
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
        $pdf->Cell(19, 1, 'Laporan Data Kategori', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',8);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Nomor Surat', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Pengirim', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Isi Disposisi', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Diarahkan Kepada', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Sifat', 1, 0, 'C');
        $pdf->Cell(3, 1, 'Deskripsi', 1, 1, 'C');
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            $xNS = $pdf->GetX();
            $yNS = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['nomor_surat'], 0, 'C', true);
            $pdf->Rect($xNS, $yNS, 3, $rowHeight);
            $pdf->SetXY($xNS + 3, $yNS);

            $xPR = $pdf->GetX();
            $yPR = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['pengirim'], 0, 'C', true);
            $pdf->Rect($xPR, $yPR, 3, $rowHeight);
            $pdf->SetXY($xPR + 3, $yPR);

            $xIS = $pdf->GetX();
            $yIS = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['instruksi'], 0, 'C', true);
            $pdf->Rect($xIS, $yIS, 3, $rowHeight);
            $pdf->SetXY($xIS + 3, $yIS);

            $xDiK = $pdf->GetX();
            $yDiK = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['ditujukan_ke'], 0, 'C', true);
            $pdf->Rect($xDiK, $yDiK, 3, $rowHeight);
            $pdf->SetXY($xDiK + 3, $yDiK);

            $xSf = $pdf->GetX();
            $ySf = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['sifat'], 0, 'C', true);
            $pdf->Rect($xSf, $ySf, 3, $rowHeight);
            $pdf->SetXY($xSf + 3, $ySf);

            $xDs = $pdf->GetX();
            $yDs = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['deskripsi'], 0, 'C', true);
            $pdf->Rect($xDs, $yDs, 3, $rowHeight);
            $pdf->SetXY($xDs + 3, $yDs);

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
        header('Content-Disposition: inline; filename="laporan_kategori.pdf"');

        $pdf->Output('I', 'laporan_kategori.pdf');
        exit;
    }
}
