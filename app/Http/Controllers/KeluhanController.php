<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kontak' => 'required',
            'pesan' => 'required',
        ]);

        Keluhan::create($request->all());

        return back()->with('success', 'Keluhan berhasil dikirim ke Admin!');
    }
}
