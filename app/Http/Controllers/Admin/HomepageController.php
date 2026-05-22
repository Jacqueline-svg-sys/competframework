<?php

namespace App\Http\Controllers\Admin;  // ← must include \Admincomposer dump-autoload

use Illuminate\Http\Request;

class HomepageController
{
    public function index()
    {
        return view('home');
    }
}