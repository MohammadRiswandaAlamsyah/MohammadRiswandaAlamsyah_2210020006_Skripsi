<?php

namespace App\Libraries;

use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;

class GoogleDrive
{
    public $service;

    public function __construct()
    {
        $client = new Google_Client();
        $client->setAuthConfig(APPPATH . 'ThirdParty/googledrive/sitakdisservice.json');
        $client->addScope(Google_Service_Drive::DRIVE);
        
        $this->service = new Google_Service_Drive($client);
    }

    public function uploadFile($filePath, $fileName, $folderId = null)
    {
        $fileMetadata = new Google_Service_Drive_DriveFile([
            'name' => $fileName,
            'parents' => $folderId ? [$folderId] : []
        ]);

        $content = file_get_contents($filePath);

        $file = $this->service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => mime_content_type($filePath),
            'uploadType' => 'multipart'
        ]);

        return $file->id;
    }
}