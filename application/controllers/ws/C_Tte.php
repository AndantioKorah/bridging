<?php

use chriskacerguis\RestServer\RestController;

class C_Tte extends RestController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function fetch_post(){
        $params = ($this->post());
        // dd(($params['widget']['debug']));
        echo json_encode($this->ttelib->postCurl($params));
    }
}
