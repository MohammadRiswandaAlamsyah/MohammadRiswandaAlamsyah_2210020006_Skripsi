<?php

namespace App\Controllers;

class testmail extends BaseController
{
    public function tesEmail()
{
    $email = \Config\Services::email();

    $email->setTo('kepaladinas133@gmail.com');
    $email->setSubject('Tes Email SITAKDIS');
    $email->setMessage('Halo, ini email percobaan dari SITAKDIS.');

    if ($email->send()) {
        echo "Email berhasil dikirim";
    } else {
        echo $email->printDebugger();
    }
}
}
