<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data['totalTransaksi'] = Transaksi::where('status', 'SELESAI')->sum('total');
        $data['totalUser'] = User::count();
        $data['totalMobils'] = Mobil::count();
        return view('home', $data);
    }
}
