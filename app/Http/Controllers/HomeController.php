<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $query = Tamu::groupBy('date')
            ->selectRaw('count(*) as total, DATE_FORMAT(created_at, "%d/%m") as date')
            ->orderBy('date', 'asc');
        $data = $query->pluck('total')->toArray();
        $labels = $query->pluck('date')->toArray();

        return view('home', compact('data','labels'));
    }
}
