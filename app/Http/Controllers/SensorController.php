<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function sensor() {
        return view('sensor');
    }

    public function hasilsensor(Request $request) {
        $lokasi = $request->input('lokasi');
        $air = $request->input('air');
        $hujan = $request->input('hujan');
        $tanah = $request->input('tanah');

        return view('hasil', compact('lokasi', 'air', 'hujan', 'tanah'));
    }
}