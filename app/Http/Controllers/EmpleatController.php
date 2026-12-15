<?php

namespace App\Http\Controllers;

use App\Models\Empleat;
use App\Enums\Departament;

class EmpleatController extends Controller
{
    public function index()
    {
        $empleats = Empleat::orderBy('nom')->get();

        return view('empleats.index', compact('empleats'));
    }

    public function perDepartament(Departament $departament)
    {
        $empleats = Empleat::where('departament', $departament)->orderBy('nom')->get();

        return view('empleats.index', compact('empleats', 'departament'));
    }

}
