<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $allTrains = Train::orderBy('giorno')
            ->orderBy('orario_di_partenza')
            ->get();

        $todayTrains = Train::whereDate('giorno', today())
            ->orderBy('orario_di_partenza')
            ->get();

        return view('index', compact('allTrains', 'todayTrains'));
    }
}
