<?php

namespace App\Controllers;

use App\Controllers\BaseController;


class Mikrotik extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Manajemen Mikrotik',
        ];
        return view('mikrotik/index', $data);
    }
}
