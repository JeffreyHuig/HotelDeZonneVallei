<?php

namespace App\Http\Controllers;

use App\Models\Bezetting;
use App\Models\Boeking;
use App\Models\HotelKamer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kamer-select' => ['required', 'integer', 'exists:hotel_kamers,id'],
            'gastnummer' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::in([$request->user()->id]),
            ],
            'groepen' => ['nullable', 'integer', 'min:0'],
            'gasten' => ['required', 'integer', 'min:1'],
            'aankomstdatum' => ['required', 'date', 'after_or_equal:today'],
            'vertrekdatum' => ['required', 'date', 'after:aankomstdatum'],
        ]);

        $boeking = new Boeking;
        $boeking->boekingsnummer = (Boeking::max('boekingsnummer') ?? 0) + 1;
        $boeking->kamernummer = $validated['kamer-select'];
        $boeking->gastnummer = $validated['gastnummer'];
        $boeking->groepen = $validated['groepen'] ?? null;
        $boeking->aantalgasten = $validated['gasten'];
        $boeking->aankomstdatum = $validated['aankomstdatum'];
        $boeking->vertrekdatum = $validated['vertrekdatum'];
        $boeking->save();

        // A room is not available while it has a booking that has not ended.
        // The scheduled command below will make it available again after the
        // vertrekdatum (and will also handle future bookings).
        HotelKamer::query()
            ->whereKey($boeking->kamernummer)
            ->update(['beschikbaarheid' => false]);

        return redirect()
            ->route('hotelkamers.index')
            ->with('success', 'De kamer is geboekt.');
    }
}
