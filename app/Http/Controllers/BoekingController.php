<?php

namespace App\Http\Controllers;

use App\Models\Bezetting;
use App\Models\HotelKamer;

class BoekingController extends Controller
{
    public function create()
    {
        $kamertypes = Bezetting::query()->orderBy('id')->get();
        $hotelkamers = HotelKamer::query()
            ->where('beschikbaarheid', true)
            ->orderBy('kamernummer')
            ->get(['id', 'kamernummer', 'bezetting_id']);

        return view('boekings.create', [
            'kamertypes' => $kamertypes,
            'hotelkamers' => $hotelkamers,
        ]);
    }
}
