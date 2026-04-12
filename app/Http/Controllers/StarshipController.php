<?php

namespace App\Http\Controllers;

use App\Models\Holodeck;
use App\Models\Starship;

class StarshipController extends Controller
{
    public function index()
    {
        $starships = Starship::with('holodeck')->get();

        return view('ships.index', [
            'ships' => $starships,
        ]);
    }

    public function create()
    {
        $holodecks = Holodeck::all();

        return view('starships.create', compact('holodecks'));
    }

    public function edit($id)
    {
        $holodecks = Holodeck::all();

        return view('starships.create', compact('holodecks'));
    }
}
