<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Tamu;

class FormTamuController extends Controller
{
   public function index()
    {
        $karyawan = \App\Models\Karyawan::orderBy('nama', 'ASC')->get()         ;
        return view('pages.form.index', compact('karyawan'));
    }

    public function store( Request $request)
    {
        $request->validate([
            'name' => 'required',
            'telp' => 'required',
            'email' => 'required |email',
            'alamat' => 'required',
            'karyawan_id' => 'required',
            'asal_instansi' => 'required',
            'keperluan' => 'required',
        ]);

        Tamu::create($request->all());
        return redirect()->route('form.index')->with('success', 'Data Berhasil Ditambahkan');
    }
}
