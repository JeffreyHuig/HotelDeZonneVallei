<?php

namespace App\Http\Controllers;

use App\Models\HotelKamer;
use Illuminate\Support\Facades\DB;

class BoekingController extends Controller
{
    public function create(){
        // $hotelKamers = HotelKamer::all();
        $kamertypes = DB::table('bezettings')->get();
        // $beschikbaarheid = HotelKamer::query()
        //     ->select('bezetting_id')
        //     ->selectRaw('COUNT(*) as aantal')
        //     ->where('beschikbaarheid', true)
        //     ->groupBy('bezetting_id')
        //     ->pluck('aantal', 'bezetting_id');

        return view('boekings.create', [
            // 'hotelkamers' => $hotelKamers,
            'kamertypes' => $kamertypes,
            // 'beschikbaarheid' => $beschikbaarheid,
        ]);
    }
}
