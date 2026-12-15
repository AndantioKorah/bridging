<?php

class C_Main extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Main', 'main');
    }

    public function index(){
        dd('asdsadsadasd');
        // redirect('login');
    }
}
