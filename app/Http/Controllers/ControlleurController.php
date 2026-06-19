<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlleurController extends Controller
{
            public function index(){
        return view('pages.controlleur.page-dashboard');
    }
}
