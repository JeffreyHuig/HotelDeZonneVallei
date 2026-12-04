<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $facilities = Facility::all();
        return view('home', [
            'facilities' => $facilities,
        ]);
    }
}
