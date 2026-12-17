<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Ttelib{
    // ganti dg url api dan token sesuai di admin panel
    public $URL;
    public $USERNAME;
    public $PASSWORD;
    public $STATE;
    protected $tte;

    public function __construct()
    {
        $this->STATE = "DEV"; //DEV = development, PROD = production
        $this->URL = DEV_URL_TTE;
        $this->USERNAME = DEV_TTE_USERNAME;
        $this->PASSWORD = DEV_TTE_PASSWORD;
        if($this->STATE == 'PROD'){
            $this->URL = PROD_URL_TTE;
            $this->USERNAME = PROD_TTE_USERNAME;
            $this->PASSWORD = PROD_TTE_PASSWORD;
        }
        
        $this->tte = &get_instance();
        $this->tte->load->model('general/M_General', 'general');
    }

    public function hash(){
        return [
            'state' => $this->STATE,
            'url' => $this->URL,
            'username' => $this->USERNAME,
            'password' => $this->PASSWORD
        ];
    }

    public function signPdfNikPass($data){
        $hash = $this->hash();
        $url = $hash['url'].'api/v2/sign/pdf';
        if($hash['state'] == 'DEV'){
            $data['nik'] = trim(TTE_NIK_DEV);
            $data['passphrase'] = trim(TTE_PASS_DEV);
        }
        $resp = $this->postCurl([
            'url' => $url,
            'data' => $data,
            'method' => 'POST',
            'username' => $hash['username'],
            'password' => $hash['password']
        ]);
        return $resp;
    }

    public function verifPdf($data){
        $hash = $this->hash();
        $url = $hash['url'].'api/v2/verify/pdf';

        return $this->postCurl([
            'url' => $url,
            'data' => $data,
            'method' => 'POST',
            'username' => $hash['username'],
            'password' => $hash['password']
        ]);
    }

    public function checkStatusUser($data){
        $hash = $this->hash();
        $url = $hash['url'].'api/v2/user/check/status';

        return $this->postCurl([
            'url' => $url,
            'data' => $data,
            'method' => 'POST',
            'username' => $hash['username'],
            'password' => $hash['password']
        ]);
    }

    public function saveLog($data){
        $this->tte->general->insert('t_log_tte', $data);
    }

    // function postCurl($url, $data, $method = "POST") {
    function postCurl($params) {
        // $id_ref = isset($data['id_ref']) ? $data['id_ref'] : 0;
        // unset($data['id_ref']);
        
        // $table_ref = isset($data['table_ref']) ? $data['table_ref'] : 0;
        // unset($data['table_ref']);
        
        $request_json = json_encode($params['data'], JSON_UNESCAPED_SLASHES); 
        $curl = curl_init();
        // dd(($request_json));
        curl_setopt_array($curl, array(
        CURLOPT_URL => $params['url'],
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        // CURLOPT_TIMEOUT => 20,
        // CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $params['method'],
        CURLOPT_POSTFIELDS => $request_json,
        CURLOPT_TIMEOUT => 50,
        // CURLOPT_HTTPAUTH => CURLAUTH_ANY,
        CURLOPT_USERPWD => $params['username'].":".$params['password'],
        CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json; charset=utf-8",
            ),
        ));

        $resp = null;

        $response = curl_exec($curl);

        $resp['code'] = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        
        $resp['data'] = $response;
        if($resp['code'] == 200){
            $resp['data'] = json_decode($response, true);
        }

        $err = curl_error($curl);
        if($err){
            $resp['err'] = $err;
        }
        
        // curl_close($curl);

        // $this->saveLog([
        //     // 'id_ref' => json_encode($id_ref),
        //     // 'table_ref' => $table_ref,
        //     'request' => $request_json,
        //     'response' => $response,
        //     'url' => $url,
        //     'url_bridging' => uri_string(),
        //     'state' => $this->STATE,
        // ]);

        return $resp;
    }

}