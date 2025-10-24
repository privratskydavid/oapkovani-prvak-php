<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Main extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }
    public function index()
    {
        return view('main_page');
    }
    public function page2(){
        echo view('main_page2'); // misto echo muze byt i return
    }
    public function page3(){
        echo view('main_page3'); // misto echo muze byt i return
    }
    public function page4(){
        echo view('main_page4'); // misto echo muze byt i return
    }
}