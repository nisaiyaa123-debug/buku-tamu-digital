<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index()
    {
        $tamus = Tamu::all();

        return view('index', compact('tamus'));
    }

    public function store(Request $request)
    {
        Tamu::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'instansi' => $request->instansi,
            'keperluan' => $request->keperluan,
            'pesan' => $request->pesan,
        ]);

        return redirect('/tamu')->with('success', 'Data tamu berhasil disimpan!');
    }
}