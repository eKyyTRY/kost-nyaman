<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $kamarKosong = Room::where('status', 'kosong')->get();

        return view('landing', [
            'kamarKosong' => $kamarKosong,
        ]);
    }
}