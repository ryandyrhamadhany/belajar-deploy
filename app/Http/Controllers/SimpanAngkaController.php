<?php

namespace App\Http\Controllers;

use App\Models\Angka;
use Illuminate\Http\Request;

class SimpanAngkaController extends Controller
{
    public function index(Request $request)
    {
        $angkadata = Angka::all();
        return view('angka', compact('angkadata'));
    }

    public function SimpanAngka(Request $request)
    {
        $angkadata = Angka::all();
        Angka::create([
            'angka' => $request->angka,
            'tanggal' => now()
        ]);
        return redirect()->route('angka.index');
    }
}
