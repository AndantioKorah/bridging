<?php

require_once APPPATH . 'libraries/CustomRestController.php';

class C_Tte extends CustomRestController
{
    public $secretKey;    

    public function __construct()
    {
        parent::__construct();

        $this->secretKey = validateToken("TTE");
    }

    public function fetch_post(){
        // $this->response(['ok' => true], 200);
        // dd("");
        $params = ($this->post());
        // dd(($params['widget']['debug']));
        $response = ($this->ttelib->postCurl($params));
        $this->response($response['data'], $response['code']);
    }

    public function signPdfNikPass_post(){
        $params = ($this->post());
        $response = ($this->ttelib->signPdfNikPass($params));
        $this->response(json_decode($response['data'], true), $response['code']);
    }

    public function checkStatusUser_post(){
        $params = ($this->post());
        $response = ($this->ttelib->checkStatusUser($params));
        $this->response($response['data'], $response['code']);
    }

    public function verifPdf_post(){
        $params = ($this->post());

        $fileurl = decryptData($params['data'], $this->secretKey);

        $file = convertToBase64($fileurl);

        $response = ($this->ttelib->verifPdf(['file' => $file]));

        $this->response($response['data'], $response['code']);
    }
}
