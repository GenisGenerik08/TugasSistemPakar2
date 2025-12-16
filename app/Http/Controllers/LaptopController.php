<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function detail($id, Request $request)
    {
        $laptop = Laptop::where('id_laptop', $id)->firstOrFail();
        $konsultasiId = $request->query('konsultasi');

        return view('laptop.detail', compact('laptop', 'konsultasiId'));
    }
}
