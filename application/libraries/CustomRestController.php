<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class CustomRestController extends RestController
{
    // Menimpa response() milik RestController: catat log lalu kirim jawaban
    public function response($data = null, $http_code = null, $continue = false)
    {
        $this->load->helper('general');
        logApi($data, $http_code);                       // helper dari General_helper
        parent::response($data, $http_code, $continue);  // WAJIB: jalankan perilaku asli
    }
}