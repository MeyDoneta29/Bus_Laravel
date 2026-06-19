<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function showCard($id)
    {
        $employe = User::findOrFail($id);
        return view('pages.admin.page-employe-card', ['employe' => $employe]);
    }
    //
}
