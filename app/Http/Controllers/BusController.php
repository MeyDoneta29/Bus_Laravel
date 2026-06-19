<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusController extends Controller
{
    public function create()
    {
        return view('pages.admin.page-bus-add');
    }

    public function edit($id)
    {
        return view('pages.admin.page-bus-update', ['id' => $id]);
    }
}
