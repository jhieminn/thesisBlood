<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BloodInventoryController extends Controller
{
    public function index()
    {
        $bloods = DB::table('blood_inventory')->select('blood_type', 'units_available')->get();
        return view('blood_inventory', compact('bloods'));
    }
}

