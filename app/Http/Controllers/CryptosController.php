<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CryptosController extends Controller
{
    public function index()
    {
        return view('cryptos.index');
    }
} 