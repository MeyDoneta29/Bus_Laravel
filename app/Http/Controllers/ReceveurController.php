<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReceveurController extends Controller
{
            public function index(){
        return view('pages.receveur.page-dashboard');
    }
}
