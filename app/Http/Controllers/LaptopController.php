<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function detail($id, Request $request)
    {
        $laptop = Laptop::findOrFail($id);
        $konsultasiId = $request->query('konsultasi');

        return view('laptop.detail', [
            'laptop' => $laptop,
            'konsultasiId' => $konsultasiId,
        ]);
    }
}
