<?php

function dd($var)
{
    var_dump($var);
    die;
}

function render($pageContent, $parent_active, $active, $data)
{
    $CI = &get_instance();
    $data['page_content'] = $pageContent;
    $data['parent_active'] = $parent_active;
    $data['active'] = $active;
    $CI->load->view('base/V_BaseLayout', $data);
}

function throwException($e){
    // $CI = &get_instance();
    // $CI->load->model('general/M_General', 'mgeneral');

    // $CI->mgeneral->catchErrorException($e);
}

function formatTextHasil($hasil_input, $nilai_normal){
    $nn = explode(" ",$nilai_normal);

    $hasil = removeTitikFromRibuan($hasil_input);
    $hasil = komaGantiTitik($hasil); 
    
    if($nn[0] == '<' && isset($nn[1])){
        $max = removeTitikFromRibuan($nn[1]);
        $max = clearString($max);
        if($hasil > $max && $hasil_input != $nilai_normal){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    } else if($nn[0] == '>' && isset($nn[1])){
        $min = removeTitikFromRibuan($nn[1]);
        $min = clearString($min);
        if($hasil < $min && $hasil_input != $nilai_normal){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    } else if(isset($nn[1]) && $nn[1] == '-' && isset($nn[2])){
        $min = removeTitikFromRibuan($nn[0]);
        $min = komaGantiTitik($min);
        
        $max = removeTitikFromRibuan($nn[2]);
        $max = komaGantiTitik($max);

        $hasil = explode(" ",$hasil_input);
        if(isset($hasil[1]) && $hasil[1] == '-' && isset($hasil[2])){
            $hasil_min = removeTitikFromRibuan($hasil[0]);
            $hasil_min = komaGantiTitik($hasil_min);
            
            $hasil_max = removeTitikFromRibuan($hasil[2]);
            $hasil_max = komaGantiTitik($hasil_max);
            // echo $hasil_min.' ; '.$min.'     '.$hasil_max.' ; '.$max;
            // echo $hasil_min < $min;
            // dd((floatval($hasil_max) > floatval($max)));
            if((floatval($hasil_min) < floatval($min)) || (floatval($hasil_max) > floatval($max))){
                return '<strong>'.$hasil_input.'*</strong>';
            }
        } else {
            $hasil = removeTitikFromRibuan($hasil_input);
            $hasil = komaGantiTitik($hasil);
            if($hasil < $min || $hasil > $max){
                return '<strong>'.$hasil_input.'*</strong>';
            }
        }
    } else if($nn[0] == 'Positif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    } else if($nn[0] == 'Negatif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    } else if($nn[0] == 'Reaktif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    } else if($nn[0] == 'Non Reaktif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>'.$hasil_input.'*</strong>';
        }
    }

    return $hasil_input;
}

function convertToBase64($path){
    // if(file_exists($path)){
        return (base64_encode(file_get_contents($path)));
    // }
    // return null;
}

function formatTextHasilNew($hasil_input, $nilai_normal, $satuan = ''){
   
    $hasil_input = trim($hasil_input);
    $nn = explode(" ",$nilai_normal);
    $hasil = $hasil_input;
    if($nn[0] == '<' && isset($nn[1])){
        $max = $nn[1];
        if($hasil > $max && $hasil_input != $nilai_normal){
            return '<strong>*</strong>';
        }
    } else if($nn[0] == '>' && isset($nn[1])){
        $min = $nn[1];
        if($hasil < $min && $hasil_input != $nilai_normal){
            return '<strong>*</strong>';
        }
    } else if(isset($nn[1]) && $nn[1] == '-' && isset($nn[2])){
        $min = $nn[0];
        $max = $nn[2];
        $hasil = explode(" ",$hasil_input);
        if(isset($hasil[1]) && $hasil[1] == '-' && isset($hasil[2])){
            $hasil_min = $hasil[0];
            $hasil_max = $hasil[2];
            if((floatval($hasil_min) < floatval($min)) || (floatval($hasil_max) > floatval($max))){
                return '<strong>*</strong>';
            }
        } else {
            $hasil = $hasil_input;
            if($satuan == 'menit'){
                $hasil = clearString($hasil_input);
            }
            if($hasil < $min || $hasil > $max){
                return '<strong>*</strong>';
            }
        }
    } else if($nn[0] == 'Positif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($nn[1]) && $nn[1] == 'OD'){
            if(isset($hasil[0]) && strcasecmp($hasil[0], 'Positif') == 0){
                return '<strong>*</strong>';
            }
        } else if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>*</strong>';
        }
    } else if($nn[0] == 'Negatif'){
        $hasil = explode(" ", $hasil_input);
        if(isset($nn[1]) && $nn[1] == 'OD'){
            if(isset($hasil[0]) && strcasecmp($hasil[0], 'Negatif') == 0){
                return '<strong>*</strong>';
            }
        } else if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>*</strong>';
        }
    
    } else if($nn[0] == 'Reaktif'){
        
        $hasil = explode(" ", $hasil_input);
        if(isset($nn[1]) && $nn[1] == 'OD'){
            if(isset($hasil[0]) && strcasecmp($hasil[0], 'Reaktif') == 0){
                return '<strong>*</strong>';
            }
        } else if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>*</strong>';
        }
    } else if($nilai_normal == 'Non Reaktif'){
        
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && isset($hasil[1]) && strcasecmp($hasil[0], $nn[0]) != 0 && strcasecmp($hasil[1], $nn[1]) != 0){
            return '<strong>*</strong>';
        } else if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>*</strong>';
        }
    } else if($nn[0] == 'Normal'){
        $hasil = explode(" ", $hasil_input);
        if(isset($hasil[0]) && strcasecmp($hasil[0], $nn[0]) != 0){
            return '<strong>*</strong>';
        }
    }
   
   
    return null;
}

function mergeParents($data){
    $i = 0;
    $list_top_parent = array();
    $final_result = null;
    foreach($data as $d){
        if(isset($final_result[$d['id']])){
            if(!empty($d['children']) && is_array($d['children'])){
                foreach($d['children'] as $ch){
                    $final_result[$d['id']]['children'][] = $ch;
                }
            }
        } else {
            $final_result[$d['id']] = $d;
        }
        $i++;
    }
    return $final_result;
}

function komaGantiTitik($string){
    return str_replace(',','.', $string);
}

function removeTitikFromRibuan($string){
    return str_replace('.','', $string);
}

function generateNorm($last_norm){
    if($last_norm){
        $cur_count_norm = ltrim($last_norm, '0');
        $cur_count_norm = floatval($cur_count_norm) + 1;
    } else {
        $cur_count_norm = 1;
    }
    return str_pad($cur_count_norm, 7, '0', STR_PAD_LEFT);
}

function explodeRangeDate($date){
    $tanggal = explode("-", $date);
    $awal = explode("/", $tanggal[0]);    
    $akhir = explode("/", $tanggal[1]);
    
    $start_date = trim($awal[2]).'-'.trim($awal[1]).'-'.trim($awal[0]);
    $end_date = trim($akhir[2]).'-'.trim($akhir[1]).'-'.trim($akhir[0]);
    return [$start_date, $end_date];
}

function getStatusTransaksi($status){
    switch($status){
        case 1:
            return 'Aktif'; break;
        case 2:
            return 'Lunas'; break;
        case 3:
            return 'Belum Lunas'; break;
        default:
            return '';
    }
}

function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function generateRandomNumber($length = 10) {
    $characters = '0123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function clearString($str){
    return str_replace('.', '', preg_replace('/[^0-9.\.]+/', '', (trim($str))));
}

function formatCurrency($data)
{
    return "Rp " . number_format($data, 0, ",", ".");
}

function formatCurrencyWithoutRp($data)
{
    return number_format($data, 0, ",", ".");
}

function formatDateOnly($data)
{
    $date1 = strtr($data, '/', '-');
    return date("d/m/Y", strtotime($date1));
}

function formatDateOnlyForEdit2($data)
{
    $date1 = strtr($data, '/', '-');
    return date("d-m-Y", strtotime($date1));
}

function formatDate($data)
{
    $date1 = strtr($data, '/', '-');
    return date("d/m/Y H:i:s", strtotime($date1));
}

function formatDateOnlyForEdit($data)
{
    return date("Y-m-d", strtotime($data));
}

function formatDateForEdit($data)
{
    return date("Y-m-d H:i:s", strtotime($data));
}

function array_flatten($array) { 
    $result = array();

    if (!is_array($array)) {
        $array = func_get_args();
    }
    foreach ($array as $key => $value) { 
      if (is_array($value)) { 
        $result = array_merge($result, array_flatten($value)); 
      } else { 
        $result = array_merge($result, array($key => $value));
      } 
    } 
    return $result; 
  }

function formatDateNamaBulan($data){
    $date_only = formatDateOnly($data);
    $explode = explode('/', $date_only);
    return $explode[0].' '.getNamaBulan($explode[1]).' '.$explode[2];
}

function getNamaBulan($bulan){
    $bulan = floatval($bulan);
    switch($bulan){
        case 1 : return 'Januari'; break;
        case 2 : return 'Februari'; break;
        case 3 : return 'Maret'; break;
        case 4 : return 'April'; break;
        case 5 : return 'Mei'; break;
        case 6 : return 'Juni'; break;
        case 7 : return 'Juli'; break;
        case 8 : return 'Agustus'; break;
        case 9 : return 'September'; break;
        case 10 : return 'Oktober'; break;
        case 11 : return 'November'; break;
        case 12 : return 'Desember'; break;
        default: return '';
    }
}

function countDiffDateLengkap($date1, $date2, $params = ''){
    $total_waktu = "";
    $tahun = 0;
    $bulan = 0;
    $hari = 0;
    $jam = 0;
    $menit = 0;
    $detik = 0;

    $date1 = strtotime($date1);
    $date2 = strtotime($date2);
    $diff = abs($date2 - $date1);

    $tahun = floor($diff / (365*60*60*24));
    $bulan = floor(($diff - $tahun * 365*60*60*24)/(30*60*60*24));
    $hari = floor(($diff - $tahun * 365*60*60*24 -  $bulan*30*60*60*24)/ (60*60*24)); 
    $jam = $hours = floor(($diff - $tahun * 365*60*60*24 - $bulan*30*60*60*24 - $hari*60*60*24) / (60*60));
    $menit = floor(($diff - $tahun * 365*60*60*24 - $bulan*30*60*60*24 - $hari*60*60*24 - $jam*60*60)/ 60);
    $detik = floor(($diff - $tahun * 365*60*60*24 - $bulan*30*60*60*24 - $hari*60*60*24 - $jam*60*60 - $menit*60)); 
    
    if($tahun != '0' && in_array('tahun', $params)){
        $total_waktu = $total_waktu.' '.$tahun.' tahun';
    } 
    if($bulan != '0' && in_array('bulan', $params)){
        $total_waktu = $total_waktu.' '.$bulan.' bulan';
    } 
    if($hari != '0' && in_array('hari', $params)){
        $total_waktu = $total_waktu.' '.$hari.' hari';
    } 
    if($jam != '0' && in_array('jam', $params)){
        $total_waktu = $total_waktu.' '.$jam.' jam';
    } 
    if($menit != '0' && in_array('menit', $params)){
        $total_waktu = $total_waktu.' '.$menit.' menit';
    } 
    if($detik != '0' && in_array('detik', $params)){
        $total_waktu = $total_waktu.' '.$detik.' detik';
    }
    if(strlen($total_waktu) == 0){
        $total_waktu = 'Hari Ini';
    }
    return $total_waktu;
}

function terbilang($x){
    $abil = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");

    if ($x < 12)
    return " " . $abil[$x];

    elseif ($x < 20)
    return terbilang($x - 10) . " Belas";
    elseif ($x < 100)
    return terbilang($x / 10) . " Puluh" . terbilang($x % 10);
    elseif ($x < 200)
    return " Seratus" . terbilang($x - 100);
    elseif ($x < 1000)
    return terbilang($x / 100) . " Ratus" . terbilang($x % 100);
    elseif ($x < 2000)
    return " Seribu" . terbilang($x - 1000);
    elseif ($x < 1000000)
    return terbilang($x / 1000) . " Ribu" . terbilang($x % 1000);
    elseif ($x < 1000000000)
    return terbilang($x / 1000000) . " Juta" . terbilang($x % 1000000);
    else
    return terbilang($x / 1000000000). " Miliar ". terbilang($x % 1000000000);
}

function isValidTokenHeader($token, $kode_merchant){
    return $token == encrypt('nikita', $kode_merchant);
}

function get_client_ip() {
    $ipaddress = '';
    if (getenv('HTTP_CLIENT_IP'))
        $ipaddress = getenv('HTTP_CLIENT_IP');
    else if(getenv('HTTP_X_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
    else if(getenv('HTTP_X_FORWARDED'))
        $ipaddress = getenv('HTTP_X_FORWARDED');
    else if(getenv('HTTP_FORWARDED_FOR'))
        $ipaddress = getenv('HTTP_FORWARDED_FOR');
    else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
    else if(getenv('REMOTE_ADDR'))
        $ipaddress = getenv('REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function encrypt($string1, $string2){
    $key = 'bridging_tte'.DEVELOPER;
    $userKey = ($string1);
    $passKey = ($string2);
    $generatedForHash = $string1.$key.strtoupper($passKey).strtoupper($userKey).$string2;
    return md5($generatedForHash);
    // return $this->general_library->encrypt($string1, $string2);
}

/*
 * PHP 7.2: ekstensi mcrypt sudah dihapus, diganti OpenSSL.
 * MCRYPT_RIJNDAEL_128 + kunci 32 byte + CBC = AES-256-CBC dengan zero padding,
 * sehingga format hasil (base64(IV + ciphertext)) tetap sama dengan versi lama
 * dan data yang dienkripsi dengan mcrypt tetap bisa didekripsi.
 */
function encrypt_custom($pure_string) {
    $key = pack('H*', "bcb04b7e103a0cd8b54763051cef08bc55abe029fdebae5e1d417e2ffb2a00a3");
    $cipher = 'aes-256-cbc';

    $plaintext = (string) $pure_string;

    $iv_size = openssl_cipher_iv_length($cipher); // 16, sama dengan mcrypt_get_iv_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_CBC)
    $iv = openssl_random_pseudo_bytes($iv_size);

    // mcrypt memakai zero padding (bukan PKCS7), jadi padding dibuat manual
    $block = 16;
    $pad = strlen($plaintext) % $block;
    if ($pad !== 0) {
        $plaintext .= str_repeat("\0", $block - $pad);
    }

    $ciphertext = openssl_encrypt($plaintext, $cipher, $key,
                                  OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);

    $ciphertext = $iv . $ciphertext;

    $ciphertext_base64 = base64_encode($ciphertext);

    return $ciphertext_base64;
}

function decrypt_custom($encrypted_string) {
    $key = pack('H*', "bcb04b7e103a0cd8b54763051cef08bc55abe029fdebae5e1d417e2ffb2a00a3");
    $cipher = 'aes-256-cbc';

    $ciphertext_dec = base64_decode($encrypted_string);

    $iv_size = openssl_cipher_iv_length($cipher);

    # retrieves the IV
    $iv_dec = substr($ciphertext_dec, 0, $iv_size);

    # retrieves the cipher text (everything except the $iv_size in the front)
    $ciphertext_dec = substr($ciphertext_dec, $iv_size);

    # sama seperti mcrypt: karakter 00h (zero padding) di akhir tidak dibuang
    $plaintext_dec = openssl_decrypt($ciphertext_dec, $cipher, $key,
                                     OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv_dec);

    return $plaintext_dec;
}

function encryptData($plaintext, $publicKey)
{
    $cipher = 'AES-256-CBC';

    // Turunkan dua kunci berbeda dari $publicKey: satu untuk enkripsi, satu untuk HMAC
    $encKey = hash('sha256', 'enc' . $publicKey, true); // 32 byte (AES-256)
    $macKey = hash('sha256', 'mac' . $publicKey, true);

    // IV acak 16 byte (openssl_random_pseudo_bytes ada sejak PHP 5)
    $iv = openssl_random_pseudo_bytes(16);

    $ciphertext = openssl_encrypt(
        (string) $plaintext,
        $cipher,
        $encKey,
        OPENSSL_RAW_DATA, // hasil mentah, bukan base64 ganda
        $iv
    );
    if ($ciphertext === false) {
        return false;
    }

    // Tanda tangan atas (iv + ciphertext) untuk mencegah pemalsuan
    $hmac = hash_hmac('sha256', $iv . $ciphertext, $macKey, true);

    // Gabung: iv(16) + ciphertext + hmac(32), lalu base64 supaya aman dikirim
    return base64_encode($iv . $ciphertext . $hmac);
}

function decryptData($encoded, $publicKey)
{
    $cipher = 'AES-256-CBC';

    $encKey = hash('sha256', 'enc' . $publicKey, true);
    $macKey = hash('sha256', 'mac' . $publicKey, true);

    $raw = base64_decode((string) $encoded, true);
    if ($raw === false || strlen($raw) < 48) { // minimal 16 (iv) + 32 (hmac)
        return false;
    }

    $iv         = substr($raw, 0, 16);
    $hmac       = substr($raw, -32);
    $ciphertext = substr($raw, 16, strlen($raw) - 48);

    // Periksa tanda tangan dulu SEBELUM dekripsi
    $calc = hash_hmac('sha256', $iv . $ciphertext, $macKey, true);
    if (!hash_equals($calc, $hmac)) {
        return false; // data diubah / kunci salah
    }

    return openssl_decrypt($ciphertext, $cipher, $encKey, OPENSSL_RAW_DATA, $iv);
}

if (!function_exists('hash_equals')) {
    function hash_equals($known, $user)
    {
        $known = (string) $known;
        $user  = (string) $user;
        if (strlen($known) !== strlen($user)) {
            return false;
        }
        $result = 0;
        for ($i = 0; $i < strlen($known); $i++) {
            $result |= ord($known[$i]) ^ ord($user[$i]);
        }
        return $result === 0;
    }
}

function checkAllowedIps($feat = ""){
    $CI = &get_instance();

    // Daftar tidak ada / kosong -> tolak semua (lebih aman)
    if (!defined('TTE_ALLOWED_IPS') || !is_array(TTE_ALLOWED_IPS) || empty(TTE_ALLOWED_IPS)) {
        $CI->response(['code' => 403, 'error' => 'Not allowed'], 403);
    }

    $ipPemanggil  = $CI->input->ip_address();
    // [BARU] Nama aplikasi pemanggil dari header X-Client-App
    $appPemanggil = strtolower(trim((string) $CI->input->get_request_header('X-Client-App', TRUE)));

    foreach (TTE_ALLOWED_IPS as $aturan) {
        if (matchClient($ipPemanggil, $appPemanggil, trim($aturan))) {   // [BARU] matchClient
            return true; // diizinkan
        }
    }

    log_message('error', 'Akses '.$feat.' ditolak dari IP: '.$ipPemanggil
        .($appPemanggil !== '' ? ' (aplikasi: '.$appPemanggil.')' : ''));

    $CI->response(['code' => 403, 'error' => 'Not allowed'], 403);
}

// [BARU] "203.175.10.90/siladen" -> IP harus 203.175.10.90 DAN header X-Client-App harus "siladen"
function matchClient($ip, $app, $aturan){
    if ($aturan === '') {
        return false;
    }

    $bagian = explode('/', $aturan);

    // Bagian terakhir berupa teks (bukan angka) = nama aplikasi
    $appWajib = '';
    if (count($bagian) > 1 && !ctype_digit(end($bagian))) {
        $appWajib = strtolower(array_pop($bagian));
    }

    if ($appWajib !== '' && $app !== $appWajib) {
        return false;
    }

    return matchIps($ip, implode('/', $bagian));
}

function validateToken($feat = "")
{
    date_default_timezone_set("Asia/Singapore");

    $CI = &get_instance();
    $params = ($CI->post());

    if(!$params['public_key']){
        $CI->response(['code' => 400, 'error' => 'Public Key di request body tidak ada'], 400);
        return false;
    }

    if(!$params['data']){
        $CI->response(['code' => 400, 'error' => 'Data di request body tidak ada'], 400);
        return false;
    }

    // Ambil token dari header (FALSE = tanpa XSS clean, supaya base64 tidak rusak)
    $token = trim((string) $CI->input->get_request_header('X-Auth-Token', FALSE));
    if ($token === '') {
        $token = isset($_SERVER['HTTP_X_AUTH_TOKEN']) ? trim($_SERVER['HTTP_X_AUTH_TOKEN']) : '';
    }
    if ($token === '') {
        $CI->response(['code' => 400, 'error' => 'Token tidak ada'], 400);
        return false;
    }

    // Decrypt
    $plain = decryptData($token, $params['public_key']);
    if ($plain === false) {
        $CI->response(['code' => 400, 'error' => 'Token tidak valid'], 400);
        return false;
    }

    // --- Langkah 1: pecah by ";" — harus minimal 3 bagian ---
    $parts = explode(';', $plain);
    if (count($parts) < 3) {
        $CI->response(['code' => 400, 'error' => 'Format token tidak lengkap'], 400);
        return false;
    }

    $publicKey = $parts[0];
    $tokenDate = $parts[1];
    $secretKey = $parts[2];

    // --- Langkah 2: cek umur token (maksimal 5 menit) ---
    // tokenDate diperlakukan sebagai UTC (lihat catatan timezone)
    $ts = strtotime($tokenDate . ' UTC');
    if ($ts === false) {
        $CI->response(['code' => 400, 'error' => 'Tanggal token tidak valid'], 400);
        return false;
    }
    if (abs(time() - $ts) > 300) { // 300 detik = 5 menit
        $CI->response(['code' => 400, 'error' => 'Inactive token'], 400);
        return false;
    }

    // --- Langkah 3: public key & secret key Anda cek sendiri (di luar fungsi,
    //     memakai secret_key yang dikembalikan di bawah) ---
    $CI->load->model('general/M_General', 'm_general');
    $client = $CI->m_general->getOne('t_api_client', 'public_key', $params['public_key'], 1);

    if(!$client){
        $CI->response(['code' => 403, 'error' => 'Unauthorized Public Key'], 403);
        return false;
    }

    if($client['secret_key'] != $secretKey){
        $CI->response(['code' => 403, 'error' => 'Secret Key not match'], 403);
        return false;
    }

    if (checkAllowedIps($feat) === true) {
        return $secretKey;
    }
    return $cocok; // false
}

function matchIps($ip, $aturan){
    if ($aturan === '') {
        return false;
    }

    if (strpos($aturan, '/') === false) {
        return $ip === $aturan;
    }

    list($jaringan, $prefix) = explode('/', $aturan, 2);
    // [BARU] prefix wajib angka 1–32
    if (!ctype_digit($prefix) || (int) $prefix < 1 || (int) $prefix > 32) {
        log_message('error', 'Format IP di TTE_ALLOWED_IPS tidak valid: ' . $aturan);
        return false;
    }

    $ipLong  = ip2long($ip);
    $netLong = ip2long($jaringan);
    if ($ipLong === false || $netLong === false) {
        return false;
    }

    $mask = (~0 << (32 - (int) $prefix)) & 0xFFFFFFFF;
    return ($ipLong & $mask) === ($netLong & $mask);
}

function logApi($data, $http_code){
    $CI =& get_instance();
    $ip  = $CI->input->ip_address();
    $app = trim((string) $CI->input->get_request_header('X-Client-App', FALSE));
    $ipClient = ($app !== '') ? $ip . '/' . $app : $ip;   // mis. "203.175.10.90/siladen"
    try {
        $CI->load->model('general/M_General', 'm_general');
        $CI->m_general->insert('t_log_api', [
            'uri'        => $CI->uri->uri_string(),
            'method'     => $CI->input->method(),
            'ip'         => $ipClient,
            'headers'    => json_encode($CI->input->request_headers()),
            'request'    => json_encode(method_exists($CI, 'post') ? $CI->post() : $CI->input->post()),
            'response'   => is_string($data) ? $data : json_encode($data),
            'http_code'  => $http_code,
            'created_date' => date('Y-m-d H:i:s'),
        ]);
    } catch (\Throwable $e) {
        log_message('error', 'Gagal mencatat log API: ' . $e->getMessage());
    }
}