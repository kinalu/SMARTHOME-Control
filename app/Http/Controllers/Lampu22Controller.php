<?php

namespace App\Http\Controllers;

use App\Models\Lampu22;
use Illuminate\Http\Request;

class Lampu22Controller extends Controller
{
    // Nyalakan 1 LED
    public function on($id)
    {
        Lampu22::where('id', $id)->update(['status' => true]);
        return response()->noContent(); // <--- tidak ada message
    }

    // Matikan 1 LED
    public function off($id)
    {
        Lampu22::where('id', $id)->update(['status' => false]);
        return response()->noContent(); // <--- tidak ada message
    }

    // Semua LED ON
    public function autoOn()
    {
        Lampu22::query()->update(['status' => true]);
        return response()->noContent(); // <--- tidak ada message
    }

    // Semua LED OFF
    public function autoOff()
    {
        Lampu22::query()->update(['status' => false]);
        return response()->noContent(); // <--- tidak ada message
    }

    // Ambil status LED (optional untuk ESP8266)
    public function status()
    {
        return Lampu22::select('id', 'status')->orderBy('id')->get();
    }
}

