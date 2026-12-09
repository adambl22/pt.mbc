<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
    $totalKain = \App\Models\Kain::count();
    $totalArtikel = \App\Models\Artikel::count();
    $totalGaleri = \App\Models\Galeri::count();
    return view('admin.dashboard', compact('totalKain', 'totalArtikel', 'totalGaleri'));
}
}