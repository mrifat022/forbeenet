<?php

namespace App\Controllers;

use Myth\Auth\Models\LoginModel;

class Home extends BaseController
{
    public function index()
    {
        return view('welcome_message');
    }
}
