<?php

namespace App\Http\Controllers;

use App\Models\Bezetting;
use App\Models\HotelKamer;
use Illuminate\Support\Facades\Auth;

class BoekingController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $kamertypes = Bezetting::query()->orderBy('id')->get();
        $hotelkamers = HotelKamer::query()
            ->where('beschikbaarheid', true)
            ->orderBy('kamernummer')
            ->get(['id', 'kamernummer', 'bezetting_id']);

        return view('boekings.create', [
            'user' => $user,
            'kamertypes' => $kamertypes,
            'hotelkamers' => $hotelkamers,
        ]);
    }
}
