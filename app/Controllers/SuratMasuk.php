<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SuratMasukModel;
use CodeIgniter\HTTP\ResponseInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class SuratMasuk extends BaseController
{
    public function index()
    {
        $model = new SuratMasukModel();

        $role = session()->get('role');
        $jabatan = session()->get('jabatan');

        // Kepala Dinas dan Admin lihat semua
        if ($role == 'Pimpinan' || $role == 'Admin') {

            $data['surat_masuk'] = $model->findAll();

        } else {

            $data['surat_masuk'] = $model
                ->select('surat_masuk.*')
                ->join(
                    'penginputan_disposisi_surat',
                    'penginputan_disposisi_surat.id_surat = surat_masuk.id_surat'
                )
                ->like('penginputan_disposisi_surat.ditujukan_ke', $jabatan)
                ->groupBy('surat_masuk.id_surat')
                ->findAll();
        }

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model;

        if ($tanggal_awal && $tanggal_akhir) {

            $query = $query
                ->where('tanggal_surat >=', $tanggal_awal)
                ->where('tanggal_surat <=', $tanggal_akhir);

        }

        $data['surat_masuk'] = $query->findAll();

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        return view('surat_masuk/tampil', $data);
    }

    public function create()
    {
        return view('surat_masuk/tambah');
    }

    public function store()
    {
        $file = $this->request->getFile('file_surat');

        if ($file->isValid()) {

            // Simpan file asli
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/surat', $newName);

            // Link file untuk QR
            $fileUrl = 'http://192.168.1.13:8080/uploads/surat/' . $newName;

            // Generate QR
            $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_L,
                'scale'      => 5,
            ]);

            // Pastikan folder qr/ ada
            if (!is_dir(FCPATH . 'qr')) {
                mkdir(FCPATH . 'qr', 0777, true);
            }

            $qrName = $newName . '.png';
            $qrPath = FCPATH . 'qr/' . $qrName;

            // Generate & simpan QR langsung ke file
            (new QRCode($options))->render($fileUrl, $qrPath);

            // Simpan ke DB
            $model = new \App\Models\SuratMasukModel();
            $model->save([
                'nomor_surat' => $this->request->getPost('nomor_surat'),
                'tanggal_surat' => $this->request->getPost('tanggal_surat'),
                'tanggal_diterima' => $this->request->getPost('tanggal_diterima'),
                'pengirim' => $this->request->getPost('pengirim'),
                'perihal' => $this->request->getPost('perihal'),
                'no_urut_penerimaan' => $this->request->getPost('no_urut_penerimaan'),

                'file_surat' => 'uploads/surat/' . $newName,
                'qr_code'    => 'qr/' . $qrName   // <-- WAJIB
            ]);
        }

        return redirect()->to('surat_masuk')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id){
        $model = new SuratMasukModel();
        $data['surat_masuk'] = $model->find($id);
        return view("surat_masuk/edit", $data);
    }

    public function update($id){
        $model = new SuratMasukModel();
            $oldData = $model->find($id);

            // Ambil file upload
            $file = $this->request->getFile('file_surat');

            // Default: pakai file lama
            $namaFile = $oldData['file_surat'];
            $qrFile   = $oldData['qr_code'];

            // Jika upload file baru
            if ($file && $file->isValid() && !$file->hasMoved()) {

                // Simpan file baru
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/surat', $newName);
                $namaFile = 'uploads/surat/' . $newName;

                // Generate QR baru
                $fileUrl = 'http://192.168.1.13:8080/uploads/surat/' . $newName;

                $options = new QROptions([
                    'version'    => 5,
                    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                    'eccLevel'   => QRCode::ECC_L,
                    'scale'      => 5,
                ]);

                if (!is_dir(FCPATH . 'qr')) {
                    mkdir(FCPATH . 'qr', 0777, true);
                }

                $qrName = $newName . '.png';
                $qrPath = FCPATH . 'qr/' . $qrName;

                (new QRCode($options))->render($fileUrl, $qrPath);

                $qrFile = 'qr/' . $qrName; // update qr
            }
                    // Siapkan data update
            $data = [
                "nomor_surat"        => $this->request->getPost('nomor_surat'),
                "tanggal_surat"      => $this->request->getPost('tanggal_surat'),
                "tanggal_diterima"   => $this->request->getPost('tanggal_diterima'),
                "pengirim"           => $this->request->getPost('pengirim'),
                "perihal"            => $this->request->getPost('perihal'),
                'no_urut_penerimaan' => $this->request->getPost('no_urut_penerimaan'),
                "file_surat"         => $namaFile,
                "qr_code"            => $qrFile,
            ];

            $model->update($id, $data);

            return redirect()->to('surat_masuk')
                ->with('success', "Data Surat Masuk Berhasil Diupdate!");
    }

    public function delete($id){
        $model = new SuratMasukModel();
        $model->delete($id);
        return redirect()->to('surat_masuk')->with('success', "Data Surat Masuk Berhasil Didelete!");
    }

    public function print()
    {
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new SuratMasukModel();

        $tanggal_awal  = $this->request->getGet('tanggal_awal');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');

        $query = $model;

        if ($tanggal_awal && $tanggal_akhir) {

            $query = $query
                ->where('tanggal_surat >=', $tanggal_awal)
                ->where('tanggal_surat <=', $tanggal_akhir);

        }

        $data = $query->findAll();


        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Surat Masuk');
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
        $pdf->Cell(19, 1, 'Laporan Data Surat Masuk', 0, 1, 'C');
        $pdf->Ln();
        $pdf->SetLineWidth(0.05);
        $pdf->SetFont('Arial','B',11);
        $pdf->SetFillColor(20,150,187);
        $pdf->Cell(1 ,1, 'No', 1, 0, 'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(2, 1, 'Nomor Surat', 1, 0, 'C');
        $pdf->Cell(2.5, 1, 'Tanggal Surat', 1, 0, 'C');
        $pdf->Cell(2.5, 1, 'Diterima Tanggal', 1, 0, 'C');
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(3, 1, 'Pengirim', 1, 0, 'C');
        $pdf->Cell(4, 1, 'Perihal', 1, 0, 'C');
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(2, 1, 'No. Urut Penerimaan', 1, 0, 'C');
        $pdf->Cell(2, 1, 'File Surat', 1, 1, 'C');

        $pdf->SetFont('Arial', '', 11);
        $pdf->SetFillColor(255, 255, 255);
        $no = 1;
        foreach ($data as $row) {
            $yStart = $pdf->GetY();
            $rowHeight = 2;
            $pdf->Cell(1, $rowHeight, $no++, 1, 0, 'C', true);
            
            // === Kolom Nomor Surat ===
            $xNS = $pdf->GetX();
            $yNS = $pdf->GetY();
            $pdf->MultiCell(2, 0.5, $row['nomor_surat'], 0, 'C', true);
            $pdf->Rect($xNS, $yNS, 2, $rowHeight);
            $pdf->SetXY($xNS + 2, $yNS);

            // === Kolom Tanggal Surat ===
            $xTS = $pdf->GetX();
            $yTS = $pdf->GetY();
            $pdf->MultiCell(
                2.5,
                0.5,
                date('d-m-Y', strtotime($row['tanggal_surat'])),
                0,
                'C',
                true
            );
            $pdf->Rect($xTS, $yTS, 2.5, $rowHeight);
            $pdf->SetXY($xTS + 2.5, $yTS);

            // === Kolom Tanggal Diterima ===
            $xTD = $pdf->GetX();
            $yTD = $pdf->GetY();
            $pdf->MultiCell(
                2.5,
                0.5,
                date('d-m-Y', strtotime($row['tanggal_diterima'])),
                0,
                'C',
                true
            );
            $pdf->Rect($xTD, $yTD, 2.5, $rowHeight);
            $pdf->SetXY($xTD + 2.5, $yTD);

            // === Kolom Pengirim ===
            $xPg = $pdf->GetX();
            $yPg = $pdf->GetY();
            $pdf->MultiCell(3, 0.5, $row['pengirim'], 0, 'C', true);
            $pdf->Rect($xPg, $yPg, 3, $rowHeight);
            $pdf->SetXY($xPg + 3, $yPg);

            // === Kolom Perihal ===
            $xPr = $pdf->GetX();
            $yPr = $pdf->GetY();
            $pdf->MultiCell(4, 0.5, $row['perihal'], 0, 'C', true);
            $pdf->Rect($xPr, $yPr, 4, $rowHeight);
            $pdf->SetXY($xPr + 4, $yPr);

            // === Kolom No. Urut Penerimaan ===
            $xNrP = $pdf->GetX();
            $yNrP = $pdf->GetY();
            $pdf->MultiCell(2, 0.5, $row['no_urut_penerimaan'], 0, 'C', true);
            $pdf->Rect($xNrP, $yNrP, 2, $rowHeight);
            $pdf->SetXY($xNrP + 2, $yNrP);

            // === Kolom File Surat (QR Code saja) ===
            $xFS = $pdf->GetX();
            $yFS = $pdf->GetY();

            $link = base_url($row['file_surat']); // link lengkap HP/Laptop

            $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_L,
                'scale'      => 5,
            ]);

            $qrName = WRITEPATH . 'uploads/qr_' . time() . '_' . rand(1000,9999) . '.png';

            // generate dan simpan file
            $qrcode = new QRCode($options);
            $qrcode->render($link, $qrName);

            // Kotak sel kolom
            $pdf->Rect($xFS, $yFS, 2, $rowHeight);

            // Tampilkan QR — otomatis di tengah kolom
            $pdf->Image($qrName, $xFS + 0.2, $yFS + 0.2, 1.6, 1.6);

            // Pindah ke kolom berikutnya
            $pdf->SetXY($xFS + 2, $yFS);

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
        header('Content-Disposition: inline; filename="laporan_surat_masuk.pdf"');

        $pdf->Output('I', 'laporan_surat_masuk.pdf');
        exit;
    }
}
