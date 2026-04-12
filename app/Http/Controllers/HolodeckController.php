<?php

namespace App\Http\Controllers;

use App\Models\Holodeck;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HolodeckController extends Controller
{
    public function index()
    {
        return view('holodecks.index', [
            'holodecks' => Holodeck::paginate(10),
        ]);
    }

    public function create()
    {
        return view('holodecks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'serial_no' => 'required|string|max:255|unique:holodecks,serial_no',
            'sw_version' => 'required|numeric',
        ]);

        Holodeck::create($validated);

        return redirect()->route('holodecks.index')
            ->with('success', 'Holodeck created successfully!');
    }

    public function show(Holodeck $holodeck)
    {
        return view('holodecks.show', compact('holodeck'));
    }

    public function edit(Holodeck $holodeck)
    {
        return view('holodecks.edit', [
            'holodeck' => $holodeck,
        ]);
    }

    public function update(Request $request, Holodeck $holodeck)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'serial_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('holodecks', 'serial_no')->ignore($holodeck->serial_no, 'serial_no'),
            ],
            'sw_version' => 'required|numeric',
        ]);

        $holodeck->update($validated);

        return redirect()->route('holodecks.show', $holodeck)
            ->with('success', 'Holodeck updated successfully!');
    }

    public function destroy(Holodeck $holodeck)
    {
        $holodeck->delete();

        return redirect()->route('holodecks.index')
            ->with('success', 'Holodeck deleted successfully!');
    }
}
