<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenginputanDisposisiSuratModel;
use App\Models\UserSistemModel;
use CodeIgniter\HTTP\ResponseInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PenginputanDisposisiSurat extends BaseController
{
    public function index()
    {
        $model = new PenginputanDisposisiSuratModel();
        $role = session()->get('role');
        $jabatan = session()->get('jabatan');
        if ($role == 'Pimpinan' || $role == 'Admin') {
            $data['penginputan_disposisi_surat'] = $model
            ->select('penginputan_disposisi_surat.*, surat_masuk.nomor_surat, surat_masuk.tanggal_surat, surat_masuk.tanggal_diterima, surat_masuk.pengirim, surat_masuk.perihal, surat_masuk.no_urut_penerimaan, surat_masuk.file_surat, surat_masuk.qr_code')
            ->join('surat_masuk', 'surat_masuk.id_surat = penginputan_disposisi_surat.id_surat')
            ->findAll();
        } else {
            $data['penginputan_disposisi_surat'] = $model
            ->select('penginputan_disposisi_surat.*, surat_masuk.nomor_surat, surat_masuk.tanggal_surat, surat_masuk.tanggal_diterima, surat_masuk.pengirim, surat_masuk.perihal, surat_masuk.no_urut_penerimaan, surat_masuk.file_surat, surat_masuk.qr_code')
            ->join('surat_masuk', 'surat_masuk.id_surat = penginputan_disposisi_surat.id_surat')
            ->like('penginputan_disposisi_surat.ditujukan_ke', $jabatan)
            ->groupBy('penginputan_disposisi_surat.id_disposisi')
            ->findAll();
        }
        return view("penginputan_disposisi_surat/tampil", $data);
    }

    private function kirimEmailDisposisi($ditujukanKe)
    {
        $email = \Config\Services::email();

        $userModel = new UserSistemModel();

        $jabatanList = explode(',', $ditujukanKe);

        foreach($jabatanList as $jabatan){

            $jabatan = trim($jabatan);

            $user = $userModel
                ->where('jabatan', $jabatan)
                ->first();

            if($user){

                $email->clear();

                $email->setTo($user['email']);

                $email->setSubject(
                    'Notifikasi Disposisi Surat Baru'
                );

                $email->setMessage(
                    'Anda menerima disposisi surat baru. '
                    .'Silakan login ke SITAKDIS untuk melihat detail disposisi.'
                );

                $email->send();
            }
        }
    }

    public function create()
    {
        $surat_masukModel = new \App\Models\SuratMasukModel();

        $data['surat_masuk'] = $surat_masukModel->findAll();

        return view('penginputan_disposisi_surat/tambah', $data);
    }

    public function store()
    {
        $model = new PenginputanDisposisiSuratModel();

        $ditujukan_ke = $this->request->getPost('ditujukan_ke');

        $ditujukanString = is_array($ditujukan_ke)
            ? implode(', ', $ditujukan_ke)
            : $ditujukan_ke;

        $data = [
            "id_surat" => $this->request->getPost('id_surat'),
            "tanggal_disposisi" => $this->request->getPost('tanggal_disposisi'),
            "ditujukan_ke" => $ditujukanString,
            "instruksi" => $this->request->getPost('instruksi')
        ];

        $model->save($data);

        $this->kirimEmailDisposisi($ditujukanString);

        
        $suratModel = new \App\Models\SuratMasukModel();

        $suratModel->update(
            $this->request->getPost('id_surat'),
            [
                'tracking_status' =>
                'PENGINPUTAN DISPOSISI SURAT'
            ]
        );

        return redirect()->to('penginputan_disposisi_surat')
            ->with('success', 'Data Penginputan Disposisi Surat Berhasil Ditambahkan!');
    }

    public function edit($id){
        $penginputan_disposisi_suratModel = new \App\Models\PenginputanDisposisiSuratModel();
        $surat_masukModel = new \App\Models\SuratMasukModel();

        $data['penginputan_disposisi_surat'] = $penginputan_disposisi_suratModel->find($id);
        $data['surat_masuk'] = $surat_masukModel->findAll();

        return view("penginputan_disposisi_surat/edit", $data);
    }

    public function update($id)
    {
        $model = new PenginputanDisposisiSuratModel();

        $ditujukan_ke = $this->request->getPost('ditujukan_ke');

        $ditujukanString = is_array($ditujukan_ke)
            ? implode(', ', $ditujukan_ke)
            : $ditujukan_ke;

        $data = [
            "id_surat" => $this->request->getPost('id_surat'),
            "tanggal_disposisi" => $this->request->getPost('tanggal_disposisi'),
            "ditujukan_ke" => $ditujukanString,
            "instruksi" => $this->request->getPost('instruksi')
        ];

        $model->update($id, $data);

        $this->kirimEmailDisposisi($ditujukanString);

        return redirect()->to('penginputan_disposisi_surat')
            ->with('success', 'Data Penginputan Disposisi Surat Berhasil Diupdate!');
    }

    public function delete($id){
        $model = new PenginputanDisposisiSuratModel();
        $model->delete($id);
        return redirect()->to('penginputan_disposisi_surat')->with('success', "Data Penginputan Disposisi Surat Berhasil Didelete!");
    }

    public function print($id)
    {
    
        require_once FCPATH . 'assets/fpdf/fpdf.php';

        $model = new \App\Models\PenginputanDisposisiSuratModel();

        $row = $model
            ->select('penginputan_disposisi_surat.*, surat_masuk.nomor_surat, surat_masuk.tanggal_surat, surat_masuk.tanggal_diterima, surat_masuk.pengirim, surat_masuk.perihal, surat_masuk.no_urut_penerimaan, surat_masuk.file_surat, surat_masuk.qr_code')
            ->join('surat_masuk', 'surat_masuk.id_surat = penginputan_disposisi_surat.id_surat')
            ->where('penginputan_disposisi_surat.id_disposisi', $id)
            ->first();

        if (!$row) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $pdf = new \FPDF('P','cm','A4');
        $pdf->AddPage();
        $pdf->SetTitle('Laporan Data Penginputan Disposisi Surat');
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
        $pdf->ln(0.5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(19, 1, 'LEMBAR DISPOSISI', 0, 1, 'C');
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Surat Dari', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . $row['pengirim'], 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Tanggal Surat', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . date('d-m-Y', strtotime($row['tanggal_surat'])), 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Nomor Surat', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . $row['nomor_surat'], 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Perihal Surat', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . $row['perihal'], 0, 1);

        $pdf->SetLineWidth(0.1);
        $pdf->Line(1, 8.7, 20, 8.7);
        $pdf->SetLineWidth(0.025);
        $pdf->Line(1, 8.82, 20, 8.82);
        $pdf->ln(1.5);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Diterima Tgl', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . date('d-m-Y', strtotime($row['tanggal_diterima'])), 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'No. Urut Penerimaan', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . $row['no_urut_penerimaan'], 0, 1);
        $pdf->SetLineWidth(0.1);
        $pdf->Line(1, 11.7, 20, 11.7);
        $pdf->SetLineWidth(0.025);
        $pdf->Line(1, 11.82, 20, 11.82);
        $pdf->ln(1);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(19, 1, 'ISI DISPOSISI', 0, 1, 'C');
        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Diajukan / Diteruskan Kepada', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . $row['ditujukan_ke'], 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Instruksi', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->MultiCell(10, 0.8, ': ' . $row['instruksi'], 0, 1);

        $pdf->SetFont('Arial','B',11);
        $pdf->Cell(6, 0.8, 'Tanggal Disposisi', 0, 0);
        $pdf->SetFont('Arial','',11);
        $pdf->Cell(10, 0.8, ': ' . date('d-m-Y', strtotime($row['tanggal_disposisi'])), 0, 1);

        $pdf->SetFont('Arial','B',11);
        $link = base_url($row['file_surat']); // link lengkap HP/Laptop
        $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                'eccLevel'   => QRCode::ECC_L,
                'scale'      => 5,
            ]);
        $qrName = WRITEPATH . 'uploads/qr_' . time() . '_' . rand(1000,9999) . '.png';
        $qrcode = new QRCode($options);
        $qrcode->render($link, $qrName);
        $pdf->Cell(6, 0.8, 'File Surat', 0, 0);
        $pdf->SetFont('Arial','',11);
        $isiQR = $pdf->Image($qrName, null, null, 2, 2);
        $pdf->Cell(10, 0.8, $isiQR, 0, 1);

        $pdf->output();

        // bersihin buffer biar PDF gak korup
        if (ob_get_length()) {
            ob_end_clean();
        }

        // header biar browser ngerti ini PDF
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="laporan_penginputan_disposisi_surat.pdf"');

        $pdf->Output('I', 'penginputan_disposisi_surat.pdf');
        exit;
    }
}
