<?php

namespace App\Controllers;

use App\Models\SuratMasukModel;
use App\Models\PenginputanDisposisiSuratModel;

class Home extends BaseController
{
    public function index()
    {
        $data['notif'] = null;

        $suratModel = new SuratMasukModel();

        $data['surat_masuk'] = $suratModel->findAll();

        if(session()->get('logged_in')){

            $jabatan = session()->get('jabatan');

            $model = new PenginputanDisposisiSuratModel();

            $data['notif'] = $model
                ->like('ditujukan_ke', $jabatan)
                ->orderBy('id_disposisi', 'DESC')
                ->first();
        }

        return view('home/home', $data);
    }
}