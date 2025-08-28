<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;

class TamuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $tamu = Tamu::with('karyawan')->when(request('tanggal'), function ($query, $tanggal) { $query->whereDate('created_at', $tanggal); })
       ->orderBy('created_at', 'DESC')->get();
       return view('pages.tamu.index', compact('tamu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tamu = Tamu::with('karyawan')->findOrFail($id);
        return view('pages.tamu.show', compact('tamu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
